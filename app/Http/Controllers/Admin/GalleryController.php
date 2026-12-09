<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryRequest;
use App\Models\Category;
use App\Models\Gallery;
use App\Services\AuditLogService;
use App\Services\FileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function __construct(
        private readonly FileService $files,
        private readonly AuditLogService $audit
    ) {
    }

    public function index(Request $request): View
    {
        $galleries = Gallery::query()->with('category')->orderBy('sort_order')->latest()->paginate(20);
        $categories = Category::query()->orderBy('sort_order')->get();

        return view('admin.galleries.index', compact('galleries', 'categories'));
    }

    public function store(GalleryRequest $request): RedirectResponse
    {
        $data = $this->payload($request);
        $data['image_path'] = $this->files->storePublic($request->file('image'), 'galleries');
        $gallery = Gallery::query()->create($data);

        $this->audit->record('gallery.created', $gallery, null, $gallery->only(['title', 'category_id', 'is_published']));

        return back()->with('success', 'Foto galeri ditambahkan.');
    }

    public function update(GalleryRequest $request, Gallery $gallery): RedirectResponse
    {
        $old = $gallery->only(['title', 'category_id', 'is_published']);
        $data = $this->payload($request);

        if ($request->hasFile('image')) {
            $this->files->delete($gallery->image_path);
            $data['image_path'] = $this->files->storePublic($request->file('image'), 'galleries');
        }

        $gallery->update($data);
        $this->audit->record('gallery.updated', $gallery, $old, $gallery->only(['title', 'category_id', 'is_published']));

        return back()->with('success', 'Foto galeri diperbarui.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        $this->files->delete($gallery->image_path);
        $gallery->delete();
        $this->audit->record('gallery.deleted', $gallery, ['title' => $gallery->title], null);

        return back()->with('success', 'Foto galeri dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(GalleryRequest $request): array
    {
        return [
            'title' => $request->input('title'),
            'category_id' => $request->input('category_id'),
            'is_published' => $request->boolean('is_published'),
            'sort_order' => (int) $request->input('sort_order', 0),
        ];
    }
}
