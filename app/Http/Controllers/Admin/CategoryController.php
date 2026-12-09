<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use App\Services\AuditLogService;
use App\Services\FileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function __construct(
        private readonly FileService $files,
        private readonly AuditLogService $audit
    ) {
    }

    public function index(Request $request): View
    {
        $query = Category::query()->withCount('products')->orderBy('sort_order');

        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->string('q')->toString() . '%');
        }

        $categories = $query->paginate(15)->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.categories.form', ['category' => new Category()]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $data = $this->payload($request);
        $category = Category::query()->create($data);

        $this->audit->record('category.created', $category, null, $data);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $old = $category->only(['name', 'slug', 'is_active', 'default_daily_capacity']);
        $category->update($this->payload($request, $category));

        $this->audit->record('category.updated', $category, $old, $category->only(['name', 'slug', 'is_active', 'default_daily_capacity']));

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->with('error', 'Kategori masih memiliki produk. Pindahkan atau hapus produk terlebih dahulu.');
        }

        $this->files->delete($category->image_path);
        $category->delete();

        $this->audit->record('category.deleted', $category, ['name' => $category->name], null);

        return back()->with('success', 'Kategori dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(CategoryRequest $request, ?Category $category = null): array
    {
        $data = [
            'name' => $request->string('name')->trim()->value(),
            'slug' => $request->string('slug')->trim()->value(),
            'description' => $request->input('description'),
            'capacity_unit' => $request->string('capacity_unit')->trim()->value(),
            'default_daily_capacity' => $request->input('default_daily_capacity'),
            'sort_order' => (int) $request->input('sort_order', 0),
            'is_active' => $request->boolean('is_active'),
            'meta_title' => $request->input('meta_title'),
            'meta_description' => $request->input('meta_description'),
        ];

        if ($request->hasFile('image')) {
            if ($category?->image_path) {
                $this->files->delete($category->image_path);
            }

            $data['image_path'] = $this->files->storePublic($request->file('image'), 'categories');
        }

        return $data;
    }
}
