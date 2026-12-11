<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', setting('store_name', 'Dapur Selaras Rasa'))</title>
    <meta name="description" content="@yield('meta_description', setting('brand_description', config('shop.brand.short_description')))">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    @include('partials.fonts')
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('head')
</head>
<body>
@php
    $__storeName = setting('store_name', 'Dapur Selaras Rasa');
    $__tagline = setting('brand_tagline', config('shop.brand.tagline'));
    $__wa = setting('whatsapp_number');
    $__cartCount = 0;
    if (auth()->check() && auth()->user()->isCustomer()) {
        $__cartCount = (int) (auth()->user()->customer?->cart?->items()->sum('quantity') ?? 0);
    }
    $__nav = [
        ['route' => 'home', 'label' => 'Beranda'],
        ['route' => 'products.index', 'label' => 'Produk'],
        ['route' => 'promotions.index', 'label' => 'Promo'],
        ['route' => 'gallery.index', 'label' => 'Galeri'],
        ['route' => 'testimonials.index', 'label' => 'Testimoni'],
        ['route' => 'faq.index', 'label' => 'FAQ'],
        ['route' => 'contact.index', 'label' => 'Kontak'],
    ];
@endphp

<header class="site-header">
    <div class="container">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand-mark">DS</span>
            <span class="brand-text">
                <strong>{{ $__storeName }}</strong>
                <span>{{ $__tagline }}</span>
            </span>
        </a>

        <nav class="nav" aria-label="Navigasi utama">
            @foreach ($__nav as $item)
                <a href="{{ route($item['route']) }}" class="nav-link {{ request()->routeIs($item['route']) || request()->routeIs(str_replace('.index', '.*', $item['route'])) ? 'is-active' : '' }}">{{ $item['label'] }}</a>
            @endforeach
        </nav>

        <div class="nav-actions">
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline btn-sm">Dashboard Admin</a>
                @else
                    <a href="{{ route('customer.cart') }}" class="btn btn-ghost btn-sm" aria-label="Keranjang">
                        🛒 Keranjang
                        @if ($__cartCount > 0)<span class="badge badge-brand">{{ $__cartCount }}</span>@endif
                    </a>
                    <a href="{{ route('customer.dashboard') }}" class="btn btn-primary btn-sm">Akun Saya</a>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
            @endauth
        </div>

        <button class="nav-toggle" type="button" data-menu-toggle aria-label="Buka menu" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

<div class="mobile-menu" data-mobile-menu>
    <div class="container">
        @foreach ($__nav as $item)
            <a href="{{ route($item['route']) }}" class="nav-link {{ request()->routeIs($item['route']) ? 'is-active' : '' }}">{{ $item['label'] }}</a>
        @endforeach
        <div class="nav-actions">
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline btn-sm">Dashboard Admin</a>
                @else
                    <a href="{{ route('customer.cart') }}" class="btn btn-outline btn-sm">Keranjang @if ($__cartCount > 0)({{ $__cartCount }})@endif</a>
                    <a href="{{ route('customer.dashboard') }}" class="btn btn-primary btn-sm">Akun Saya</a>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
            @endauth
        </div>
    </div>
</div>

<main>
    <div class="container" style="padding-top: 1rem;">
        @include('partials.flash')
    </div>
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="{{ route('home') }}" class="brand">
                    <span class="brand-mark">DS</span>
                    <span class="brand-text">
                        <strong>{{ $__storeName }}</strong>
                        <span>{{ $__tagline }}</span>
                    </span>
                </a>
                <p style="margin-top: 1rem; font-size: .9rem; color: #a9bbb0; max-width: 34ch;">
                    {{ setting('brand_description', config('shop.brand.short_description')) }}
                </p>
            </div>
            <div>
                <h4>Jelajahi</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('products.index') }}">Katalog Produk</a></li>
                    <li><a href="{{ route('promotions.index') }}">Promo &amp; Voucher</a></li>
                    <li><a href="{{ route('gallery.index') }}">Galeri</a></li>
                    <li><a href="{{ route('testimonials.index') }}">Testimoni</a></li>
                </ul>
            </div>
            <div>
                <h4>Bantuan</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('faq.index') }}">Pertanyaan Umum</a></li>
                    <li><a href="{{ route('contact.index') }}">Hubungi Kami</a></li>
                    <li><a href="{{ route('customer.custom-orders.create') }}">Custom Order</a></li>
                    <li><a href="{{ route('login') }}">Masuk Akun</a></li>
                </ul>
            </div>
            <div>
                <h4>Kontak</h4>
                <ul class="footer-links">
                    @if (setting('business_address'))
                        <li>{{ setting('business_address') }}</li>
                    @endif
                    @if (setting('contact_email'))
                        <li><a href="mailto:{{ setting('contact_email') }}">{{ setting('contact_email') }}</a></li>
                    @endif
                    @if ($__wa)
                        <li><a href="{{ wa_url($__wa) }}" target="_blank" rel="noopener">WhatsApp: {{ $__wa }}</a></li>
                    @endif
                    @if (setting('operational_hours'))
                        <li>{{ setting('operational_hours') }}</li>
                    @endif
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; {{ now()->year }} {{ $__storeName }}. Semua hak dilindungi.</span>
            <span>
                Catering rumahan dengan bahan pilihan.
                &middot;
                <a href="{{ route('credits.index') }}" style="color:inherit;text-decoration:underline">Kredit Foto</a>
            </span>
        </div>
    </div>
</footer>

<script src="{{ asset('js/app.js') }}" defer></script>
@stack('scripts')
</body>
</html>
