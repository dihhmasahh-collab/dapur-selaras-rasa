<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BannerRequest;
use App\Models\Banner;
use App\Services\AuditLogService;
use App\Services\FileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function __construct(
        private readonly FileService $files,
        private readonly AuditLogService $audit
    ) {
    }

    public function index(Request $request): View
    {
        $banners = Banner::query()->orderBy('sort_order')->latest()->paginate(15);

        return view('admin.banners.index', compact('banners'));
    }

    public function store(BannerRequest $request): RedirectResponse
    {
        $data = $this->payload($request);
        $data['image_path'] = $this->files->storePublic($request->file('image'), 'banners');
        $banner = Banner::query()->create($data);

        $this->audit->record('banner.created', $banner, null, $banner->only(['title', 'position', 'is_active']));

        return back()->with('success', 'Banner ditambahkan.');
    }

    public function update(BannerRequest $request, Banner $banner): RedirectResponse
    {
        $old = $banner->only(['title', 'position', 'is_active']);
        $data = $this->payload($request);

        if ($request->hasFile('image')) {
            $this->files->delete($banner->image_path);
            $data['image_path'] = $this->files->storePublic($request->file('image'), 'banners');
        }

        $banner->update($data);
        $this->audit->record('banner.updated', $banner, $old, $banner->only(['title', 'position', 'is_active']));

        return back()->with('success', 'Banner diperbarui.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $this->files->delete($banner->image_path);
        $banner->delete();
        $this->audit->record('banner.deleted', $banner, ['title' => $banner->title], null);

        return back()->with('success', 'Banner dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(BannerRequest $request): array
    {
        return [
            'title' => $request->input('title'),
            'link_url' => $request->input('link_url'),
            'position' => $request->string('position')->trim()->value(),
            'sort_order' => (int) $request->input('sort_order', 0),
            'is_active' => $request->boolean('is_active'),
            'starts_at' => $request->input('starts_at') ?: null,
            'ends_at' => $request->input('ends_at') ?: null,
        ];
    }
}
