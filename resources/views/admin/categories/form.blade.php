@extends('layouts.admin')

@php($isEdit = $category->exists)

@section('title', $isEdit ? 'Ubah Kategori' : 'Kategori Baru')
@section('breadcrumb', 'Katalog / Kategori')
@section('page_title', $isEdit ? 'Ubah Kategori' : 'Kategori Baru')

@section('content')
    <div class="content-tight">
        <form method="POST"
              action="{{ $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
              enctype="multipart/form-data" novalidate>
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="card mb-3">
                <div class="card-header"><h2>Informasi Kategori</h2></div>
                <div class="card-body">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Nama kategori <span class="req">*</span></label>
                            <input id="name" type="text" name="name" value="{{ old('name', $category->name) }}"
                                   class="input @error('name') is-invalid @enderror" required maxlength="100">
                            @error('name')<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label for="slug">Slug <span class="req">*</span></label>
                            <input id="slug" type="text" name="slug" value="{{ old('slug', $category->slug) }}"
                                   class="input mono @error('slug') is-invalid @enderror" required maxlength="120" placeholder="otomatis-dari-nama">
                            @error('slug')<div class="error-text">{{ $message }}</div>@enderror
                            <div class="hint">Digunakan pada URL katalog. Huruf kecil, angka, dan tanda hubung.</div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description">Deskripsi</label>
                        <textarea id="description" name="description" class="textarea @error('description') is-invalid @enderror"
                                  rows="3" maxlength="2000">{{ old('description', $category->description) }}</textarea>
                        @error('description')<div class="error-text">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="capacity_unit">Satuan kapasitas <span class="req">*</span></label>
                            <input id="capacity_unit" type="text" name="capacity_unit"
                                   value="{{ old('capacity_unit', $category->capacity_unit) }}"
                                   class="input @error('capacity_unit') is-invalid @enderror" required maxlength="30" placeholder="porsi, paket, box, pcs">
                            @error('capacity_unit')<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label for="default_daily_capacity">Kapasitas default per hari</label>
                            <input id="default_daily_capacity" type="number" name="default_daily_capacity"
                                   value="{{ old('default_daily_capacity', $category->default_daily_capacity) }}"
                                   class="input @error('default_daily_capacity') is-invalid @enderror" min="1" max="1000000" placeholder="Kosongkan = tak terbatas">
                            @error('default_daily_capacity')<div class="error-text">{{ $message }}</div>@enderror
                            <div class="hint">Dipakai jika tidak ada kapasitas harian khusus untuk tanggal tertentu.</div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="sort_order">Urutan tampil</label>
                            <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}"
                                   class="input @error('sort_order') is-invalid @enderror" min="0" max="1000">
                            @error('sort_order')<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label for="image">Gambar kategori</label>
                            <input id="image" type="file" name="image" class="input @error('image') is-invalid @enderror"
                                   accept=".jpg,.jpeg,.png,.webp" data-file-preview="#category-image-preview">
                            @error('image')<div class="error-text">{{ $message }}</div>@enderror
                            <div class="hint">JPG, PNG, WEBP. Maks. 4 MB.</div>
                            <div id="category-image-preview" style="margin-top:.6rem">
                                @if ($category->image_path)
                                    <img src="{{ asset('storage/' . ltrim($category->image_path, '/')) }}" alt="{{ $category->name }}"
                                         style="max-height:140px;border-radius:10px;border:1px solid var(--line)">
                                @endif
                            </div>
                        </div>
                    </div>

                    <label class="checkbox">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true))>
                        Tampilkan kategori di website
                    </label>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header"><h2>SEO (Opsional)</h2></div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="meta_title">Meta title</label>
                        <input id="meta_title" type="text" name="meta_title" value="{{ old('meta_title', $category->meta_title) }}"
                               class="input @error('meta_title') is-invalid @enderror" maxlength="255">
                        @error('meta_title')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label for="meta_description">Meta description</label>
                        <textarea id="meta_description" name="meta_description" class="textarea @error('meta_description') is-invalid @enderror"
                                  rows="2" maxlength="1000">{{ old('meta_description', $category->meta_description) }}</textarea>
                        @error('meta_description')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="flex gap-sm">
                <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Buat Kategori' }}</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </div>
@endsection
