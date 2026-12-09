@extends('layouts.public')

@section('title', $product->meta_title ?: ($product->name . ' — ' . setting('store_name', 'Dapur Selaras Rasa')))
@section('meta_description', $product->meta_description ?: \Illuminate\Support\Str::limit(strip_tags($product->description ?? ''), 150))

@section('content')
    @php
        $variants = $product->variants;
        $images = $product->images;
        $mainImage = $images->firstWhere('is_primary', true) ?? $images->first();
        $minOrder = max(1, (int) $product->min_order);
        $unit = $product->category?->capacity_unit ?? 'pcs';
        $canOrder = auth()->check() && auth()->user()->isCustomer();
    @endphp

    <div class="container" style="padding-top:1rem">
        <nav class="text-sm text-muted" aria-label="Breadcrumb" style="margin-bottom:1rem">
            <a href="{{ route('home') }}">Beranda</a> /
            <a href="{{ route('products.index') }}">Produk</a> /
            @if ($product->category)
                <a href="{{ route('products.index', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a> /
            @endif
            <span>{{ $product->name }}</span>
        </nav>
    </div>

    <section class="section-tight">
        <div class="container">
            <div class="detail-grid">
                <div data-gallery>
                    <div class="card" style="overflow:hidden">
                        @if ($mainImage)
                            <img data-gallery-main src="{{ asset('storage/' . ltrim($mainImage->path, '/')) }}" alt="{{ $mainImage->alt_text ?: $product->name }}" style="width:100%;aspect-ratio:4/3;object-fit:cover">
                        @else
                            <div class="ph" style="width:100%;aspect-ratio:4/3;display:grid;place-items:center;font-family:var(--font-display);font-size:2rem;color:var(--brand);background:linear-gradient(150deg,var(--brand-050),var(--surface-alt))">
                                {{ $product->name }}
                            </div>
                        @endif
                    </div>
                    @if ($images->count() > 1)
                        <div class="thumb-row">
                            @foreach ($images as $index => $image)
                                <button type="button" class="thumb {{ $index === 0 ? 'is-active' : '' }}" data-gallery-thumb data-src="{{ asset('storage/' . ltrim($image->path, '/')) }}">
                                    <img src="{{ asset('storage/' . ltrim($image->path, '/')) }}" alt="{{ $image->alt_text ?: $product->name }}">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="sticky-col">
                    <div class="card card-pad">
                        @if ($product->category)
                            <span class="badge badge-brand">{{ $product->category->name }}</span>
                        @endif
                        <h1 style="font-size:1.9rem;margin:.5rem 0 .3rem">{{ $product->name }}</h1>
                        <div class="flex-center gap-sm text-sm text-muted" style="margin-bottom:.8rem">
                            <span>Min. {{ $minOrder }} {{ $unit }}</span>
                            <span>•</span>
                            <span>Kapasitas {{ $product->capacity_units }} {{ $unit }}/pesanan</span>
                        </div>

                        <div style="font-size:2rem;font-weight:800;color:var(--brand-700);line-height:1.1" id="product-price">
                            {{ rupiah($product->startingPrice()) }}
                        </div>
                        <p class="text-xs text-muted" style="margin-top:.2rem">Harga per {{ $unit }}, belum termasuk ongkir.</p>

                        @if (! $product->is_active)
                            <div class="alert alert-warning mt-2"><span class="alert-icon">!</span><div>Produk sedang tidak tersedia.</div></div>
                        @endif

                        @if ($canOrder && $variants->isNotEmpty())
                            <form method="POST" action="{{ route('customer.cart.add') }}" class="mt-2" id="add-to-cart-form">
                                @csrf
                                <span class="label">Pilih varian</span>
                                <div class="stack" style="margin-bottom:1rem">
                                    @foreach ($variants as $variant)
                                        @php($variantPrice = (float) $product->price_base + (float) $variant->price_adjustment)
                                        <label class="checkbox" style="justify-content:space-between;padding:.55rem .75rem;border:1px solid var(--line);border-radius:10px;width:100%">
                                            <span class="flex-center gap-sm">
                                                <input type="radio" name="product_variant_id" value="{{ $variant->id }}" data-price-label="{{ rupiah($variantPrice) }}" @checked($loop->first) required>
                                                {{ $variant->name }}
                                            </span>
                                            <strong class="text-sm">{{ rupiah($variantPrice) }}</strong>
                                        </label>
                                    @endforeach
                                </div>

                                <div class="flex-between" style="margin-bottom:1rem">
                                    <span class="label" style="margin:0">Jumlah ({{ $unit }})</span>
                                    <div class="qty" data-qty>
                                        <button type="button" data-qty-btn="minus" aria-label="Kurangi">−</button>
                                        <input type="number" name="quantity" value="{{ $minOrder }}" min="{{ $minOrder }}" max="999" inputmode="numeric">
                                        <button type="button" data-qty-btn="plus" aria-label="Tambah">+</button>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary btn-lg btn-block">Tambah ke Keranjang</button>
                            </form>

                            <form method="POST" action="{{ route('customer.wishlist.toggle', $product) }}" style="margin-top:.6rem">
                                @csrf
                                <button type="submit" class="btn btn-outline btn-block">♡ Simpan ke Wishlist</button>
                            </form>
                        @elseif ($canOrder && $variants->isEmpty())
                            <div class="alert alert-warning mt-2"><span class="alert-icon">!</span><div>Varian produk belum tersedia. Silakan hubungi admin untuk pemesanan.</div></div>
                            <a href="{{ route('contact.index') }}" class="btn btn-outline btn-block mt-1">Hubungi Kami</a>
                        @else
                            <div class="alert alert-info mt-2"><span class="alert-icon">i</span><div>Masuk sebagai pelanggan untuk memesan produk ini.</div></div>
                            <div class="btn-group" style="display:grid;gap:.5rem;margin-top:.6rem">
                                <a href="{{ route('login') }}" class="btn btn-primary btn-block">Masuk untuk Memesan</a>
                                <a href="{{ route('register') }}" class="btn btn-outline btn-block">Daftar Akun</a>
                            </div>
                        @endif

                        <div class="divider"></div>
                        <ul class="text-sm text-muted" style="list-style:none;padding:0;margin:0;display:grid;gap:.4rem">
                            <li>✓ Bahan segar dan proses higienis</li>
                            <li>✓ Kapasitas harian terjamin</li>
                            <li>✓ Bisa konsultasi via WhatsApp sebelum memesan</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-tight">
        <div class="container">
            <div class="grid" style="grid-template-columns: 1.6fr 1fr; gap:1.5rem; align-items:start">
                <div class="card card-pad">
                    <h2 style="font-size:1.3rem">Deskripsi</h2>
                    <div class="text-muted" style="white-space:pre-line">{!! nl2br(e($product->description ?: 'Belum ada deskripsi untuk produk ini.')) !!}</div>
                </div>
                <div class="card card-pad">
                    <h2 style="font-size:1.3rem">Ringkasan</h2>
                    <dl class="dl">
                        <dt>Kategori</dt><dd>{{ $product->category?->name ?? '-' }}</dd>
                        <dt>Min. pesanan</dt><dd>{{ $minOrder }} {{ $unit }}</dd>
                        <dt>Kapasitas</dt><dd>{{ $product->capacity_units }} {{ $unit }}</dd>
                        <dt>Harga mulai</dt><dd>{{ rupiah($product->startingPrice()) }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    <section class="section-tight" style="background:#fff;border-block:1px solid var(--line)">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Ulasan Pesanan</span>
                    <h2>Apa kata pelanggan</h2>
                </div>
            </div>
            @if ($reviews->isEmpty())
                <p class="text-muted">Belum ada ulasan untuk produk ini. Ulasan berasal dari pesanan yang sudah selesai.</p>
            @else
                <div class="grid grid-2">
                    @foreach ($reviews as $review)
                        <div class="card card-pad">
                            <div class="flex-between">
                                <x-stars :rating="$review->rating" />
                                <span class="text-xs text-muted">{{ $review->created_at?->format('d M Y') }}</span>
                            </div>
                            <p style="margin:.6rem 0 .4rem">{{ $review->comment ?: 'Pelanggan tidak menuliskan komentar.' }}</p>
                            <strong class="text-sm">{{ $review->order?->customer?->user?->name ?? 'Pelanggan' }}</strong>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="section-tight">
            <div class="container">
                <div class="section-head">
                    <div><span class="eyebrow">Lainnya</span><h2>Produk serupa</h2></div>
                </div>
                <div class="grid grid-4">
                    @foreach ($related as $item)
                        <x-product-card :product="$item" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

@push('scripts')
<script>
    document.querySelectorAll('input[name="product_variant_id"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            var label = document.getElementById('product-price');
            if (label && radio.checked) label.textContent = radio.getAttribute('data-price-label');
        });
    });
</script>
@endpush
