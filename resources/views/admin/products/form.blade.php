@extends('layouts.admin')

@php($isEdit = $product->exists)

@section('title', $isEdit ? 'Ubah Produk' : 'Produk Baru')
@section('breadcrumb', 'Katalog / Produk')
@section('page_title', $isEdit ? 'Ubah Produk' : 'Produk Baru')

@section('content')
    <div class="content-tight">
        <form method="POST"
              action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}"
              novalidate>
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="card mb-3">
                <div class="card-header"><h2>Informasi Produk</h2></div>
                <div class="card-body">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Nama produk <span class="req">*</span></label>
                            <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}"
                                   class="input @error('name') is-invalid @enderror" required maxlength="150">
                            @error('name')<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label for="category_id">Kategori <span class="req">*</span></label>
                            <select id="category_id" name="category_id" class="select @error('category_id') is-invalid @enderror" required>
                                <option value="">Pilih kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="slug">Slug <span class="req">*</span></label>
                        <input id="slug" type="text" name="slug" value="{{ old('slug', $product->slug) }}"
                               class="input mono @error('slug') is-invalid @enderror" required maxlength="180" placeholder="otomatis-dari-nama">
                        @error('slug')<div class="error-text">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label for="description">Deskripsi</label>
                        <textarea id="description" name="description" class="textarea @error('description') is-invalid @enderror"
                                  rows="4" maxlength="5000">{{ old('description', $product->description) }}</textarea>
                        @error('description')<div class="error-text">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="price_base">Harga dasar <span class="req">*</span></label>
                            <div class="input-group">
                                <input id="price_base" type="number" step="0.01" name="price_base"
                                       value="{{ old('price_base', money_input($product->price_base)) }}"
                                       class="input @error('price_base') is-invalid @enderror" required min="0" max="999999999">
                            </div>
                            @error('price_base')<div class="error-text">{{ $message }}</div>@enderror
                            <div class="hint">Harga sebelum penyesuaian varian.</div>
                        </div>
                        <div class="form-group">
                            <label for="min_order">Minimum pesanan <span class="req">*</span></label>
                            <input id="min_order" type="number" name="min_order" value="{{ old('min_order', $product->min_order ?? 1) }}"
                                   class="input @error('min_order') is-invalid @enderror" required min="1" max="10000">
                            @error('min_order')<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="capacity_units">Unit kapasitas per item <span class="req">*</span></label>
                            <input id="capacity_units" type="number" name="capacity_units" value="{{ old('capacity_units', $product->capacity_units ?? 1) }}"
                                   class="input @error('capacity_units') is-invalid @enderror" required min="1" max="10000">
                            @error('capacity_units')<div class="error-text">{{ $message }}</div>@enderror
                            <div class="hint">Berapa unit kapasitas kategori yang terpakai untuk tiap item.</div>
                        </div>
                        <div class="form-group" style="display:flex;align-items:flex-end">
                            <label class="checkbox">
                                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))>
                                Tampilkan produk di katalog
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header"><h2>SEO (Opsional)</h2></div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="meta_title">Meta title</label>
                        <input id="meta_title" type="text" name="meta_title" value="{{ old('meta_title', $product->meta_title) }}"
                               class="input @error('meta_title') is-invalid @enderror" maxlength="255">
                        @error('meta_title')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label for="meta_description">Meta description</label>
                        <textarea id="meta_description" name="meta_description" class="textarea @error('meta_description') is-invalid @enderror"
                                  rows="2" maxlength="1000">{{ old('meta_description', $product->meta_description) }}</textarea>
                        @error('meta_description')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="flex gap-sm mb-3">
                <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Buat Produk' }}</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-ghost">Kembali</a>
            </div>
        </form>

        @if ($isEdit)
            <div class="card mb-3">
                <div class="card-header"><h2>Varian Produk</h2></div>
                <div class="card-body">
                    @if ($product->variants->isEmpty())
                        <p class="text-muted text-sm">Belum ada varian. Tambahkan minimal satu varian agar produk dapat dipesan.</p>
                    @else
                        <div class="table-wrap mb-3">
                            <table class="table table-compact">
                                <thead>
                                    <tr>
                                        <th>Nama Varian</th>
                                        <th class="right">Penyesuaian Harga</th>
                                        <th class="right">Harga Efektif</th>
                                        <th class="center">Urutan</th>
                                        <th class="center">Status</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($product->variants as $variant)
                                        <tr>
                                            <td colspan="6" style="padding:0">
                                                <form method="POST" action="{{ route('admin.products.variants.update', [$product, $variant]) }}" novalidate>
                                                    @csrf
                                                    @method('PUT')
                                                    <div style="display:grid;grid-template-columns:1.4fr .9fr .9fr .6fr .7fr auto;gap:.5rem;align-items:center;padding:.55rem .9rem">
                                                        <input type="text" name="name" value="{{ $variant->name }}" class="input" required maxlength="100">
                                                        <input type="number" step="0.01" name="price_adjustment" value="{{ money_input($variant->price_adjustment) }}" class="input" required>
                                                        <span class="text-sm font-semibold" style="text-align:right">{{ rupiah((float) $product->price_base + (float) $variant->price_adjustment) }}</span>
                                                        <input type="number" name="sort_order" value="{{ $variant->sort_order }}" class="input" min="0" max="1000">
                                                        <label class="checkbox"><input type="checkbox" name="is_active" value="1" @checked($variant->is_active)> Aktif</label>
                                                        <span class="row-actions" style="justify-content:flex-end">
                                                            <button type="submit" class="btn btn-outline btn-xs">Simpan</button>
                                                        </span>
                                                    </div>
                                                </form>
                                                <form method="POST" action="{{ route('admin.products.variants.destroy', [$product, $variant]) }}"
                                                      style="padding:0 .9rem .55rem" data-confirm="Hapus varian {{ $variant->name }}?">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-ghost btn-xs" style="color:var(--danger)">Hapus varian</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    <h3 style="font-size:1rem">Tambah Varian</h3>
                    <form method="POST" action="{{ route('admin.products.variants.store', $product) }}" class="mt-2" novalidate>
                        @csrf
                        <div class="form-row">
                            <div class="form-group">
                                <label>Nama varian <span class="req">*</span></label>
                                <input type="text" name="name" value="{{ old('name') }}" class="input" required maxlength="100" placeholder="Contoh: Ukuran Besar">
                            </div>
                            <div class="form-group">
                                <label>Penyesuaian harga <span class="req">*</span></label>
                                <input type="number" step="0.01" name="price_adjustment" value="{{ old('price_adjustment', 0) }}" class="input" required>
                                <div class="hint">Boleh negatif untuk diskon varian.</div>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Urutan</label>
                                <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" class="input" min="0" max="1000">
                            </div>
                            <div class="form-group" style="display:flex;align-items:flex-end">
                                <label class="checkbox"><input type="checkbox" name="is_active" value="1" checked> Aktif</label>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-outline btn-sm">+ Tambah Varian</button>
                    </form>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header"><h2>Gambar Produk</h2></div>
                <div class="card-body">
                    @if ($product->images->isEmpty())
                        <p class="text-muted text-sm">Belum ada gambar. Gambar pertama otomatis menjadi gambar utama.</p>
                    @else
                        <div class="grid grid-4 mb-3">
                            @foreach ($product->images as $image)
                                <div class="card" style="overflow:hidden">
                                    <div style="aspect-ratio:4/3;background:var(--surface-alt)">
                                        <img src="{{ asset('storage/' . ltrim($image->path, '/')) }}" alt="{{ $image->alt_text }}" style="width:100%;height:100%;object-fit:cover">
                                    </div>
                                    <div class="card-body" style="padding:.7rem">
                                        <div class="text-xs truncate">{{ $image->alt_text }}</div>
                                        @if ($image->is_primary)
                                            <span class="badge badge-brand mt-1">Gambar utama</span>
                                        @else
                                            <form method="POST" action="{{ route('admin.products.images.primary', [$product, $image]) }}" class="mt-1">
                                                @csrf
                                                <button type="submit" class="btn btn-ghost btn-xs">Jadikan utama</button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('admin.products.images.destroy', [$product, $image]) }}" class="mt-1" data-confirm="Hapus gambar ini?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-ghost btn-xs" style="color:var(--danger)">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <h3 style="font-size:1rem">Tambah Gambar</h3>
                    <form method="POST" action="{{ route('admin.products.images.store', $product) }}" enctype="multipart/form-data" class="mt-2" novalidate>
                        @csrf
                        <div class="form-row">
                            <div class="form-group">
                                <label>File gambar <span class="req">*</span></label>
                                <input type="file" name="image" class="input" accept=".jpg,.jpeg,.png,.webp" required data-file-preview="#product-image-preview">
                                <div class="hint">JPG, PNG, WEBP. Maks. 4 MB.</div>
                                <div id="product-image-preview" style="margin-top:.6rem"></div>
                            </div>
                            <div class="form-group">
                                <label>Teks alternatif <span class="req">*</span></label>
                                <input type="text" name="alt_text" value="{{ old('alt_text') }}" class="input" required maxlength="255" placeholder="Deskripsi singkat gambar">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Urutan</label>
                                <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" class="input" min="0" max="1000">
                            </div>
                            <div class="form-group" style="display:flex;align-items:flex-end">
                                <label class="checkbox"><input type="checkbox" name="is_primary" value="1"> Jadikan gambar utama</label>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-outline btn-sm">+ Unggah Gambar</button>
                    </form>
                </div>
            </div>
        @else
            <div class="alert alert-info">
                <span class="alert-icon">i</span>
                <div>Simpan produk terlebih dahulu untuk menambahkan varian dan gambar.</div>
            </div>
        @endif
    </div>
@endsection
