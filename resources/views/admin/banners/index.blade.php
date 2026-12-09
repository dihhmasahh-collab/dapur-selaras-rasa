@extends('layouts.admin')

@section('title', 'Banner')
@section('breadcrumb', 'Marketing')
@section('page_title', 'Banner')

@section('content')
    <div class="page-head">
        <div>
            <p style="margin:0">Kelola banner promosi yang tampil di halaman utama dan katalog.</p>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header"><h2>Tambah Banner</h2></div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.banners.store') }}" enctype="multipart/form-data" novalidate>
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label for="new-title">Judul</label>
                        <input id="new-title" type="text" name="title" value="{{ old('title') }}" class="input @error('title') is-invalid @enderror" maxlength="150">
                        @error('title')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="new-position">Posisi <span class="req">*</span></label>
                        <input id="new-position" type="text" name="position" value="{{ old('position', 'home_hero') }}" class="input @error('position') is-invalid @enderror" required maxlength="50" placeholder="home_hero, home_promo, catalog_top">
                        @error('position')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="form-group">
                    <label for="new-image">Gambar <span class="req">*</span></label>
                    <input id="new-image" type="file" name="image" class="input @error('image') is-invalid @enderror" accept=".jpg,.jpeg,.png,.webp" required data-file-preview="#new-banner-preview">
                    @error('image')<div class="error-text">{{ $message }}</div>@enderror
                    <div class="hint">JPG, PNG, WEBP. Maks. 4 MB. Rasio disarankan 16:9 atau 3:1.</div>
                    <div id="new-banner-preview" style="margin-top:.6rem"></div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="new-link">URL tautan</label>
                        <input id="new-link" type="text" name="link_url" value="{{ old('link_url') }}" class="input @error('link_url') is-invalid @enderror" maxlength="255" placeholder="/promo atau https://...">
                        @error('link_url')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="new-sort">Urutan</label>
                        <input id="new-sort" type="number" name="sort_order" value="{{ old('sort_order', 0) }}" class="input @error('sort_order') is-invalid @enderror" min="0" max="1000">
                        @error('sort_order')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="new-starts">Mulai tampil</label>
                        <input id="new-starts" type="datetime-local" name="starts_at" value="{{ old('starts_at') }}" class="input @error('starts_at') is-invalid @enderror">
                        @error('starts_at')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="new-ends">Berakhir</label>
                        <input id="new-ends" type="datetime-local" name="ends_at" value="{{ old('ends_at') }}" class="input @error('ends_at') is-invalid @enderror">
                        @error('ends_at')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="flex-between gap-sm flex-wrap">
                    <label class="checkbox"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))> Aktifkan banner</label>
                    <button type="submit" class="btn btn-primary">Unggah Banner</button>
                </div>
            </form>
        </div>
    </div>

    @if ($banners->isEmpty())
        <x-empty-state title="Belum ada banner" text="Tambahkan banner untuk mempercantik halaman utama." icon="🖼️" />
    @else
        <div class="stack">
            @foreach ($banners as $banner)
                <div class="card">
                    <div class="card-body">
                        <div class="grid" style="grid-template-columns:220px 1fr;gap:1.25rem;align-items:start">
                            <div style="border-radius:12px;overflow:hidden;background:var(--surface-alt);aspect-ratio:16/9">
                                <img src="{{ asset('storage/' . ltrim($banner->image_path, '/')) }}" alt="{{ $banner->title ?: 'Banner' }}" style="width:100%;height:100%;object-fit:cover">
                            </div>
                            <div>
                                <div class="flex-center gap-sm flex-wrap mb-1">
                                    <strong>{{ $banner->title ?: 'Tanpa judul' }}</strong>
                                    <span class="badge badge-neutral">{{ $banner->position }}</span>
                                    <span class="badge {{ $banner->is_active ? 'badge-success' : 'badge-neutral' }}">{{ $banner->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                </div>
                                <div class="text-sm text-muted">
                                    Urutan {{ $banner->sort_order }}
                                    @if ($banner->link_url) • <a href="{{ $banner->link_url }}" target="_blank" rel="noopener">{{ $banner->link_url }}</a>@endif
                                    @if ($banner->starts_at || $banner->ends_at)
                                        • {{ $banner->starts_at?->format('d M Y') ?? '…' }} — {{ $banner->ends_at?->format('d M Y') ?? '…' }}
                                    @endif
                                </div>

                                <details class="mt-2">
                                    <summary class="btn btn-outline btn-sm" style="cursor:pointer">Ubah Banner</summary>
                                    <form method="POST" action="{{ route('admin.banners.update', $banner) }}" enctype="multipart/form-data" class="mt-2" novalidate>
                                        @csrf
                                        @method('PUT')
                                        <div class="form-row">
                                            <div class="form-group">
                                                <label>Judul</label>
                                                <input type="text" name="title" value="{{ $banner->title }}" class="input" maxlength="150">
                                            </div>
                                            <div class="form-group">
                                                <label>Posisi <span class="req">*</span></label>
                                                <input type="text" name="position" value="{{ $banner->position }}" class="input" required maxlength="50">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Ganti gambar (opsional)</label>
                                            <input type="file" name="image" class="input" accept=".jpg,.jpeg,.png,.webp" data-file-preview="#banner-preview-{{ $banner->id }}">
                                            <div class="hint">Kosongkan jika tidak ingin mengganti gambar.</div>
                                            <div id="banner-preview-{{ $banner->id }}" style="margin-top:.6rem"></div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group">
                                                <label>URL tautan</label>
                                                <input type="text" name="link_url" value="{{ $banner->link_url }}" class="input" maxlength="255">
                                            </div>
                                            <div class="form-group">
                                                <label>Urutan</label>
                                                <input type="number" name="sort_order" value="{{ $banner->sort_order }}" class="input" min="0" max="1000">
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group">
                                                <label>Mulai tampil</label>
                                                <input type="datetime-local" name="starts_at" value="{{ $banner->starts_at?->format('Y-m-d\TH:i') }}" class="input">
                                            </div>
                                            <div class="form-group">
                                                <label>Berakhir</label>
                                                <input type="datetime-local" name="ends_at" value="{{ $banner->ends_at?->format('Y-m-d\TH:i') }}" class="input">
                                            </div>
                                        </div>
                                        <div class="flex-between gap-sm flex-wrap">
                                            <label class="checkbox"><input type="checkbox" name="is_active" value="1" @checked($banner->is_active)> Aktifkan banner</label>
                                            <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </details>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer flex-between">
                        <span class="text-xs text-muted">Dibuat {{ $banner->created_at?->format('d M Y') }}</span>
                        <form method="POST" action="{{ route('admin.banners.destroy', $banner) }}" data-confirm="Hapus banner ini?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-ghost btn-xs" style="color:var(--danger)">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
        {{ $banners->links('partials.pagination') }}
    @endif
@endsection
