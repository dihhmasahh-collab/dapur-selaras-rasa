@extends('layouts.public')

@section('title', setting('store_name', 'Dapur Selaras Rasa') . ' — ' . setting('brand_tagline', config('shop.brand.tagline')))
@section('meta_description', setting('brand_description', config('shop.brand.short_description')))

@section('content')
    @php
        $hero = $banners->first();
        $wa = setting('whatsapp_number');
        $heroProduct = $products->first();
        $heroImage = $hero
            ? asset('storage/' . ltrim($hero->image_path, '/'))
            : $heroProduct?->imageUrl();
        $heroAlt = $hero?->title ?? $heroProduct?->name ?? 'Sajian Dapur Selaras Rasa';
        $productTotal = $categories->sum('products_count');
    @endphp

    <section class="hero">
        <div class="container hero-inner">
            <div>
                <span class="hero-eyebrow">✦ Catering rumahan dengan bahan pilihan</span>
                <h1>{{ setting('brand_tagline', config('shop.brand.tagline')) }}</h1>
                <p class="lead">{{ setting('brand_description', config('shop.brand.short_description')) }}</p>
                <div class="hero-actions">
                    <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">Lihat Menu</a>
                    <a href="{{ route('customer.custom-orders.create') }}" class="btn btn-outline btn-lg">Custom Order</a>
                </div>
                <div class="hero-stats">
                    <div class="hero-stat"><strong>{{ $categories->count() }}</strong><span>Kategori menu</span></div>
                    <div class="hero-stat"><strong>{{ $productTotal ?: $products->count() }}+</strong><span>Pilihan produk</span></div>
                    <div class="hero-stat"><strong>100%</strong><span>Halal &amp; higienis</span></div>
                </div>
            </div>
            <div class="hero-media">
                @if ($heroImage)
                    <img src="{{ $heroImage }}" alt="{{ $heroAlt }}">
                @else
                    <div class="hero-ph">Hantaran • Tumpeng<br>Kue • Snack Box</div>
                @endif
                <div class="hero-float">
                    <span class="cat-ico">🍱</span>
                    <div>
                        <strong style="display:block;font-size:.9rem">Pesan untuk acara Anda</strong>
                        <span class="text-xs text-muted">Kapasitas harian terbatas, pesan lebih awal.</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-tight">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Kategori</span>
                    <h2>Temukan sesuai kebutuhan</h2>
                </div>
                <a href="{{ route('products.index') }}" class="btn btn-outline btn-sm">Semua Produk</a>
            </div>
            <div class="grid grid-4">
                @foreach ($categories as $category)
                    <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="cat-tile">
                        <span class="cat-ico">🍽️</span>
                        <div>
                            <strong>{{ $category->name }}</strong>
                            <span>{{ $category->products_count }} produk</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Pilihan terbaru</span>
                    <h2>Menu favorit pelanggan</h2>
                    <p>Dibuat segar setiap hari dengan bahan berkualitas.</p>
                </div>
                <a href="{{ route('products.index') }}" class="btn btn-outline btn-sm">Lihat semua</a>
            </div>

            @if ($products->isEmpty())
                <x-empty-state title="Belum ada produk" text="Menu akan segera hadir. Silakan kembali lagi nanti." icon="🍽️" />
            @else
                <div class="grid grid-4">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    @if ($promotions->isNotEmpty())
        <section class="section-tight" style="background: var(--brand-050);">
            <div class="container">
                <div class="section-head">
                    <div>
                        <span class="eyebrow">Penawaran</span>
                        <h2>Promo yang sedang berlangsung</h2>
                    </div>
                    <a href="{{ route('promotions.index') }}" class="btn btn-outline btn-sm">Semua promo</a>
                </div>
                <div class="grid grid-3">
                    @foreach ($promotions as $promotion)
                        <div class="card card-pad">
                            <span class="badge badge-brand">Promo</span>
                            <h3 style="margin:.6rem 0 .3rem">{{ $promotion->title }}</h3>
                            <p class="text-muted text-sm mb-0">
                                @if ($promotion->discount_type === 'percent')
                                    Diskon {{ rtrim(rtrim(number_format((float) $promotion->discount_value, 2, ',', '.'), '0'), ',') }}%
                                @else
                                    Potongan {{ rupiah($promotion->discount_value) }}
                                @endif
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section">
        <div class="container">
            <div class="grid grid-3" style="align-items:stretch">
                <div class="card card-pad">
                    <span class="cat-ico">🌿</span>
                    <h3 class="mt-2">Bahan segar setiap hari</h3>
                    <p class="text-muted text-sm mb-0">Kami memilih bahan terbaik dan memasak dalam porsi kecil agar rasa tetap prima.</p>
                </div>
                <div class="card card-pad">
                    <span class="cat-ico">📅</span>
                    <h3 class="mt-2">Kapasitas terjamin</h3>
                    <p class="text-muted text-sm mb-0">Setiap tanggal memiliki kuota produksi. Pesanan Anda pasti dikerjakan tepat waktu.</p>
                </div>
                <div class="card card-pad">
                    <span class="cat-ico">🎨</span>
                    <h3 class="mt-2">Bisa custom tema</h3>
                    <p class="text-muted text-sm mb-0">Ceritakan konsep acara Anda, kami bantu wujudkan hantaran dan sajian yang sesuai.</p>
                </div>
            </div>
        </div>
    </section>

    @if ($testimonials->isNotEmpty())
        <section class="section-tight" style="background:#fff;border-block:1px solid var(--line)">
            <div class="container">
                <div class="section-head">
                    <div>
                        <span class="eyebrow">Testimoni</span>
                        <h2>Kata mereka</h2>
                    </div>
                    <a href="{{ route('testimonials.index') }}" class="btn btn-outline btn-sm">Semua testimoni</a>
                </div>
                <div class="grid grid-3">
                    @foreach ($testimonials as $testimonial)
                        <div class="card card-pad">
                            <x-stars :rating="$testimonial->rating ?? 5" />
                            <p style="margin:.7rem 0">“{{ $testimonial->content }}”</p>
                            <strong class="text-sm">{{ $testimonial->name }}</strong>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($faqs->isNotEmpty())
        <section class="section">
            <div class="container container-narrow">
                <div class="section-head">
                    <div>
                        <span class="eyebrow">FAQ</span>
                        <h2>Pertanyaan yang sering diajukan</h2>
                    </div>
                    <a href="{{ route('faq.index') }}" class="btn btn-outline btn-sm">Semua FAQ</a>
                </div>
                @foreach ($faqs as $faq)
                    <details class="card card-pad" style="margin-bottom:.7rem">
                        <summary class="font-semibold" style="cursor:pointer;list-style:none;display:flex;justify-content:space-between;gap:1rem">
                            {{ $faq->question }} <span class="text-muted">+</span>
                        </summary>
                        <p class="text-muted mt-1 mb-0">{{ $faq->answer }}</p>
                    </details>
                @endforeach
            </div>
        </section>
    @endif

    <section class="section-tight">
        <div class="container">
            <div class="card card-pad" style="background: linear-gradient(135deg, var(--espresso), var(--brand)); color:var(--cream); border:0">
                <div class="flex-between flex-wrap gap" style="align-items:center">
                    <div>
                        <h2 style="color:#fff;margin-bottom:.3rem">Siap memesan untuk acara Anda?</h2>
                        <p style="margin:0;color:#e4d3c2">Hubungi kami atau buat custom order sekarang.</p>
                    </div>
                    <div class="btn-group">
                        <a href="{{ route('customer.custom-orders.create') }}" class="btn btn-white">Buat Custom Order</a>
                        @if ($wa)
                            <a href="{{ wa_url($wa, 'Halo, saya ingin bertanya tentang pesanan.') }}" target="_blank" rel="noopener" class="btn btn-accent">WhatsApp</a>
                        @else
                            <a href="{{ route('contact.index') }}" class="btn btn-accent">Hubungi Kami</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
