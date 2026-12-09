<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private readonly AuditLogService $audit)
    {
    }

    public function index(Request $request): View
    {
        $query = Product::query()->with(['category', 'images'])->withCount('variants');

        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->string('q')->toString() . '%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->integer('category'));
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->string('status')->toString() === 'active');
        }

        $products = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::query()->orderBy('sort_order')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('sort_order')->get();

        return view('admin.products.form', ['product' => new Product(), 'categories' => $categories]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $product = Product::query()->create($this->payload($request));
        $this->audit->record('product.created', $product, null, $product->only(['name', 'price_base', 'is_active']));

        return redirect()->route('admin.products.edit', $product)->with('success', 'Produk dibuat. Tambahkan varian dan gambar.');
    }

    public function edit(Product $product): View
    {
        $product->load(['variants' => fn ($q) => $q->orderBy('sort_order'), 'images' => fn ($q) => $q->orderByDesc('is_primary')->orderBy('sort_order')]);
        $categories = Category::query()->orderBy('sort_order')->get();

        return view('admin.products.form', compact('product', 'categories'));
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $old = $product->only(['name', 'price_base', 'capacity_units', 'min_order', 'is_active', 'category_id']);
        $product->update($this->payload($request));
        $this->audit->record('product.updated', $product, $old, $product->only(['name', 'price_base', 'capacity_units', 'min_order', 'is_active', 'category_id']));

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();
        $this->audit->record('product.deleted', $product, ['name' => $product->name], null);

        return back()->with('success', 'Produk dinonaktifkan (soft delete).');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(ProductRequest $request): array
    {
        return [
            'category_id' => (int) $request->input('category_id'),
            'name' => $request->string('name')->trim()->value(),
            'slug' => $request->string('slug')->trim()->value(),
            'description' => $request->input('description'),
            'price_base' => $request->input('price_base'),
            'capacity_units' => max(1, (int) $request->input('capacity_units')),
            'min_order' => max(1, (int) $request->input('min_order')),
            'is_active' => $request->boolean('is_active'),
            'meta_title' => $request->input('meta_title'),
            'meta_description' => $request->input('meta_description'),
        ];
    }
}
