<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductImageRequest;
use App\Models\Product;
use App\Models\ProductImage;
use App\Services\AuditLogService;
use App\Services\FileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ProductImageController extends Controller
{
    public function __construct(
        private readonly FileService $files,
        private readonly AuditLogService $audit
    ) {
    }

    public function store(ProductImageRequest $request, Product $product): RedirectResponse
    {
        DB::transaction(function () use ($request, $product) {
            $isPrimary = $request->boolean('is_primary') || $product->images()->count() === 0;

            if ($isPrimary) {
                $product->images()->update(['is_primary' => false]);
            }

            $image = $product->images()->create([
                'path' => $this->files->storePublic($request->file('image'), 'products'),
                'alt_text' => $request->string('alt_text')->trim()->value(),
                'is_primary' => $isPrimary,
                'sort_order' => (int) $request->input('sort_order', 0),
            ]);

            $this->audit->record('product_image.created', $image, null, ['product_id' => $product->id]);
        });

        return back()->with('success', 'Gambar produk ditambahkan.');
    }

    public function destroy(Product $product, ProductImage $image): RedirectResponse
    {
        abort_unless((int) $image->product_id === (int) $product->id, 404);

        $wasPrimary = $image->is_primary;
        $this->files->delete($image->path);
        $image->delete();

        if ($wasPrimary) {
            $product->images()->orderBy('sort_order')->first()?->update(['is_primary' => true]);
        }

        $this->audit->record('product_image.deleted', $image, ['product_id' => $product->id], null);

        return back()->with('success', 'Gambar produk dihapus.');
    }

    public function primary(Product $product, ProductImage $image): RedirectResponse
    {
        abort_unless((int) $image->product_id === (int) $product->id, 404);

        DB::transaction(function () use ($product, $image) {
            $product->images()->update(['is_primary' => false]);
            $image->update(['is_primary' => true]);
        });

        return back()->with('success', 'Gambar utama diperbarui.');
    }
}
