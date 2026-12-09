@extends('layouts.admin')

@section('title', 'Promo')
@section('breadcrumb', 'Marketing')
@section('page_title', 'Promo')

@section('content')
    @php
        $typeLabels = [
            'product_discount' => 'Diskon Produk',
            'category_discount' => 'Diskon Kategori',
            'bundle' => 'Paket Bundling',
            'flash_sale' => 'Flash Sale',
        ];
    @endphp

    <div class="page-head">
        <div>
            <p style="margin:0">Atur promo diskon untuk produk atau kategori tertentu.</p>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header"><h2>Buat Promo Baru</h2></div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.promotions.store') }}" novalidate>
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label for="new-title">Judul promo <span class="req">*</span></label>
                        <input id="new-title" type="text" name="title" value="{{ old('title') }}" class="input @error('title') is-invalid @enderror" required maxlength="150">
                        @error('title')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="new-type">Jenis promo <span class="req">*</span></label>
                        <select id="new-type" name="type" class="select @error('type') is-invalid @enderror" required>
                            @foreach ($typeLabels as $value => $label)
                                <option value="{{ $value }}" @selected(old('type') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('type')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="new-discount-type">Tipe diskon <span class="req">*</span></label>
                        <select id="new-discount-type" name="discount_type" class="select @error('discount_type') is-invalid @enderror" required>
                            <option value="percent" @selected(old('discount_type') === 'percent')>Persen (%)</option>
                            <option value="fixed" @selected(old('discount_type') === 'fixed')>Nominal (Rp)</option>
                        </select>
                        @error('discount_type')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="new-discount-value">Nilai diskon <span class="req">*</span></label>
                        <input id="new-discount-value" type="number" step="0.01" name="discount_value" value="{{ old('discount_value') }}" class="input @error('discount_value') is-invalid @enderror" required min="0">
                        @error('discount_value')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="new-starts">Mulai</label>
                        <input id="new-starts" type="datetime-local" name="starts_at" value="{{ old('starts_at') }}" class="input @error('starts_at') is-invalid @enderror">
                        @error('starts_at')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="new-ends">Berakhir</label>
                        <input id="new-ends" type="datetime-local" name="ends_at" value="{{ old('ends_at') }}" class="input @error('ends_at') is-invalid @enderror">
                        @error('ends_at')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="new-banner">Banner (opsional)</label>
                        <select id="new-banner" name="banner_id" class="select">
                            <option value="">Tanpa banner</option>
                            @foreach ($banners as $banner)
                                <option value="{{ $banner->id }}" @selected((string) old('banner_id') === (string) $banner->id)>{{ $banner->title ?: 'Banner #' . $banner->id }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group" style="display:flex;align-items:flex-end">
                        <label class="checkbox"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))> Aktifkan promo</label>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="new-target-type">Target</label>
                        <select id="new-target-type" name="target_type" class="select">
                            <option value="">Semua produk</option>
                            <option value="product" @selected(old('target_type') === 'product')>Produk tertentu</option>
                            <option value="category" @selected(old('target_type') === 'category')>Kategori tertentu</option>
                        </select>
                        <div class="hint">Pilih target lalu pilih item di samping.</div>
                    </div>
                    <div class="form-group">
                        <label for="new-target-ids">Pilih produk/kategori</label>
                        <select id="new-target-ids" name="target_ids[]" class="select" multiple size="5">
                            <optgroup label="Produk">
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" @selected(in_array($product->id, (array) old('target_ids', [])))>{{ $product->name }}</option>
                                @endforeach
                            </optgroup>
                            <optgroup label="Kategori">
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(in_array($category->id, (array) old('target_ids', [])))>{{ $category->name }}</option>
                                @endforeach
                            </optgroup>
                        </select>
                        @error('target_ids')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Buat Promo</button>
            </form>
        </div>
    </div>

    @if ($promotions->isEmpty())
        <x-empty-state title="Belum ada promo" text="Promo yang aktif akan tampil di halaman promosi." icon="📣" />
    @else
        <div class="stack">
            @foreach ($promotions as $promotion)
                <div class="card">
                    <div class="card-header">
                        <div>
                            <strong>{{ $promotion->title }}</strong>
                            <div class="text-xs text-muted">{{ $typeLabels[$promotion->type] ?? $promotion->type }}</div>
                        </div>
                        <div class="flex-center gap-sm">
                            <span class="badge badge-brand">
                                {{ $promotion->discount_type === 'percent' ? rtrim(rtrim(number_format((float) $promotion->discount_value, 2, ',', '.'), '0'), ',') . '%' : rupiah($promotion->discount_value) }}
                            </span>
                            <span class="badge {{ $promotion->is_active ? 'badge-success' : 'badge-neutral' }}">{{ $promotion->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="flex gap-lg flex-wrap text-sm mb-2">
                            <div><span class="text-muted">Periode:</span> <strong>{{ $promotion->starts_at?->format('d M Y H:i') ?? 'Sekarang' }} — {{ $promotion->ends_at?->format('d M Y H:i') ?? 'Tanpa batas' }}</strong></div>
                            <div><span class="text-muted">Banner:</span> <strong>{{ $promotion->banner?->title ?? '-' }}</strong></div>
                            <div><span class="text-muted">Target:</span> <strong>{{ $promotion->targets->count() }} item</strong></div>
                        </div>
                        @if ($promotion->targets->isNotEmpty())
                            <div class="text-xs text-muted mb-2">
                                {{ $promotion->targets->take(8)->map(fn ($t) => ucfirst($t->target_type) . ' #' . $t->target_id)->implode(', ') }}{{ $promotion->targets->count() > 8 ? ', …' : '' }}
                            </div>
                        @endif

                        <details>
                            <summary class="btn btn-outline btn-sm" style="cursor:pointer">Ubah Promo</summary>
                            @php
                                $currentTargetType = $promotion->targets->first()?->target_type;
                                $currentTargetIds = $promotion->targets->pluck('target_id')->all();
                            @endphp
                            <form method="POST" action="{{ route('admin.promotions.update', $promotion) }}" class="mt-2" novalidate>
                                @csrf
                                @method('PUT')
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Judul promo <span class="req">*</span></label>
                                        <input type="text" name="title" value="{{ $promotion->title }}" class="input" required maxlength="150">
                                    </div>
                                    <div class="form-group">
                                        <label>Jenis promo <span class="req">*</span></label>
                                        <select name="type" class="select" required>
                                            @foreach ($typeLabels as $value => $label)
                                                <option value="{{ $value }}" @selected($promotion->type === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Tipe diskon <span class="req">*</span></label>
                                        <select name="discount_type" class="select" required>
                                            <option value="percent" @selected($promotion->discount_type === 'percent')>Persen (%)</option>
                                            <option value="fixed" @selected($promotion->discount_type === 'fixed')>Nominal (Rp)</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Nilai diskon <span class="req">*</span></label>
                                        <input type="number" step="0.01" name="discount_value" value="{{ money_input($promotion->discount_value) }}" class="input" required min="0">
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Mulai</label>
                                        <input type="datetime-local" name="starts_at" value="{{ $promotion->starts_at?->format('Y-m-d\TH:i') }}" class="input">
                                    </div>
                                    <div class="form-group">
                                        <label>Berakhir</label>
                                        <input type="datetime-local" name="ends_at" value="{{ $promotion->ends_at?->format('Y-m-d\TH:i') }}" class="input">
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Banner</label>
                                        <select name="banner_id" class="select">
                                            <option value="">Tanpa banner</option>
                                            @foreach ($banners as $banner)
                                                <option value="{{ $banner->id }}" @selected((string) $promotion->banner_id === (string) $banner->id)>{{ $banner->title ?: 'Banner #' . $banner->id }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group" style="display:flex;align-items:flex-end">
                                        <label class="checkbox"><input type="checkbox" name="is_active" value="1" @checked($promotion->is_active)> Aktifkan promo</label>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Target</label>
                                        <select name="target_type" class="select">
                                            <option value="">Semua produk</option>
                                            <option value="product" @selected($currentTargetType === 'product')>Produk tertentu</option>
                                            <option value="category" @selected($currentTargetType === 'category')>Kategori tertentu</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Pilih produk/kategori</label>
                                        <select name="target_ids[]" class="select" multiple size="5">
                                            <optgroup label="Produk">
                                                @foreach ($products as $product)
                                                    <option value="{{ $product->id }}" @selected(in_array($product->id, $currentTargetIds))>{{ $product->name }}</option>
                                                @endforeach
                                            </optgroup>
                                            <optgroup label="Kategori">
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}" @selected(in_array($category->id, $currentTargetIds))>{{ $category->name }}</option>
                                                @endforeach
                                            </optgroup>
                                        </select>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                            </form>
                        </details>
                    </div>
                    <div class="card-footer flex-between">
                        <span class="text-xs text-muted">Dibuat {{ $promotion->created_at?->format('d M Y') }}</span>
                        <form method="POST" action="{{ route('admin.promotions.destroy', $promotion) }}" data-confirm="Hapus promo {{ $promotion->title }}?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-ghost btn-xs" style="color:var(--danger)">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
        {{ $promotions->links('partials.pagination') }}
    @endif
@endsection
