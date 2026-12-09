@extends('layouts.admin')

@section('title', 'Galeri')
@section('breadcrumb', 'Marketing')
@section('page_title', 'Galeri')

@section('content')
    <div class="page-head">
        <div>
            <p style="margin:0">Foto galeri yang dipublikasikan tampil di halaman galeri publik.</p>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header"><h2>Tambah Foto</h2></div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.galleries.store') }}" enctype="multipart/form-data" novalidate>
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label for="new-title">Judul</label>
                        <input id="new-title" type="text" name="title" value="{{ old('title') }}" class="input @error('title') is-invalid @enderror" maxlength="150">
                        @error('title')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="new-category">Kategori</label>
                        <select id="new-category" name="category_id" class="select @error('category_id') is-invalid @enderror">
                            <option value="">Tanpa kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="form-group">
                    <label for="new-image">Gambar <span class="req">*</span></label>
                    <input id="new-image" type="file" name="image" class="input @error('image') is-invalid @enderror" accept=".jpg,.jpeg,.png,.webp" required data-file-preview="#new-gallery-preview">
                    @error('image')<div class="error-text">{{ $message }}</div>@enderror
                    <div class="hint">JPG, PNG, WEBP. Maks. 4 MB.</div>
                    <div id="new-gallery-preview" style="margin-top:.6rem"></div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="new-sort">Urutan</label>
                        <input id="new-sort" type="number" name="sort_order" value="{{ old('sort_order', 0) }}" class="input @error('sort_order') is-invalid @enderror" min="0" max="1000">
                        @error('sort_order')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group" style="display:flex;align-items:flex-end">
                        <label class="checkbox"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', true))> Publikasikan</label>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Unggah Foto</button>
            </form>
        </div>
    </div>

    @if ($galleries->isEmpty())
        <x-empty-state title="Belum ada foto galeri" text="Unggah foto menu dan acara untuk mempercantik galeri." icon="📷" />
    @else
        <div class="grid grid-3">
            @foreach ($galleries as $gallery)
                <div class="card" style="overflow:hidden">
                    <div style="aspect-ratio:4/3;background:var(--surface-alt)">
                        <img src="{{ asset('storage/' . ltrim($gallery->image_path, '/')) }}" alt="{{ $gallery->title ?: 'Galeri' }}" style="width:100%;height:100%;object-fit:cover">
                    </div>
                    <div class="card-body" style="padding:.9rem">
                        <div class="flex-between gap-sm">
                            <strong class="text-sm truncate">{{ $gallery->title ?: 'Tanpa judul' }}</strong>
                            <span class="badge {{ $gallery->is_published ? 'badge-success' : 'badge-neutral' }}">{{ $gallery->is_published ? 'Terbit' : 'Draft' }}</span>
                        </div>
                        <div class="text-xs text-muted">{{ $gallery->category?->name ?? 'Tanpa kategori' }} • urutan {{ $gallery->sort_order }}</div>

                        <details class="mt-2">
                            <summary class="btn btn-outline btn-xs" style="cursor:pointer">Ubah</summary>
                            <form method="POST" action="{{ route('admin.galleries.update', $gallery) }}" enctype="multipart/form-data" class="mt-2" novalidate>
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label>Judul</label>
                                    <input type="text" name="title" value="{{ $gallery->title }}" class="input" maxlength="150">
                                </div>
                                <div class="form-group">
                                    <label>Kategori</label>
                                    <select name="category_id" class="select">
                                        <option value="">Tanpa kategori</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}" @selected((string) $gallery->category_id === (string) $category->id)>{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Ganti gambar (opsional)</label>
                                    <input type="file" name="image" class="input" accept=".jpg,.jpeg,.png,.webp" data-file-preview="#gallery-preview-{{ $gallery->id }}">
                                    <div id="gallery-preview-{{ $gallery->id }}" style="margin-top:.4rem"></div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Urutan</label>
                                        <input type="number" name="sort_order" value="{{ $gallery->sort_order }}" class="input" min="0" max="1000">
                                    </div>
                                    <div class="form-group" style="display:flex;align-items:flex-end">
                                        <label class="checkbox"><input type="checkbox" name="is_published" value="1" @checked($gallery->is_published)> Publikasikan</label>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary btn-xs">Simpan</button>
                            </form>
                        </details>
                    </div>
                    <div class="card-footer" style="text-align:right;padding:.6rem .9rem">
                        <form method="POST" action="{{ route('admin.galleries.destroy', $gallery) }}" data-confirm="Hapus foto ini?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-ghost btn-xs" style="color:var(--danger)">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
        {{ $galleries->links('partials.pagination') }}
    @endif
@endsection
