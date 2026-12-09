<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VariantRequest;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;

class ProductVariantController extends Controller
{
    public function __construct(private readonly AuditLogService $audit)
    {
    }

    public function store(VariantRequest $request, Product $product): RedirectResponse
    {
        $variant = $product->variants()->create([
            'name' => $request->string('name')->trim()->value(),
            'price_adjustment' => $request->input('price_adjustment'),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) $request->input('sort_order', 0),
        ]);

        $this->audit->record('product_variant.created', $variant, null, $variant->only(['name', 'price_adjustment']));

        return back()->with('success', 'Varian ditambahkan.');
    }

    public function update(VariantRequest $request, Product $product, ProductVariant $variant): RedirectResponse
    {
        abort_unless((int) $variant->product_id === (int) $product->id, 404);

        $old = $variant->only(['name', 'price_adjustment', 'is_active']);
        $variant->update([
            'name' => $request->string('name')->trim()->value(),
            'price_adjustment' => $request->input('price_adjustment'),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) $request->input('sort_order', 0),
        ]);

        $this->audit->record('product_variant.updated', $variant, $old, $variant->only(['name', 'price_adjustment', 'is_active']));

        return back()->with('success', 'Varian diperbarui.');
    }

    public function destroy(Product $product, ProductVariant $variant): RedirectResponse
    {
        abort_unless((int) $variant->product_id === (int) $product->id, 404);

        if ($variant->orderItems()->exists()) {
            $variant->update(['is_active' => false]);

            return back()->with('success', 'Varian dipakai pada pesanan, jadi hanya dinonaktifkan.');
        }

        $variant->delete();
        $this->audit->record('product_variant.deleted', $variant, ['name' => $variant->name], null);

        return back()->with('success', 'Varian dihapus.');
    }
}
