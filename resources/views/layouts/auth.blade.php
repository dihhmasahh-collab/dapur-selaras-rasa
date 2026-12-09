<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk') — {{ setting('store_name', 'Dapur Selaras Rasa') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    @include('partials.fonts')
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="auth-wrap">
    <aside class="auth-aside">
        <div class="auth-aside-inner">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-mark">DS</span>
                <span class="brand-text">
                    <strong>{{ setting('store_name', 'Dapur Selaras Rasa') }}</strong>
                    <span>{{ setting('brand_tagline', config('shop.brand.tagline')) }}</span>
                </span>
            </a>
        </div>
        <div class="auth-aside-inner">
            <span class="badge" style="background: rgba(255,255,255,.16); color:#fff;">Catering rumahan</span>
            <h1 style="margin-top: 1rem;">Momen istimewa, sajian yang berkesan.</h1>
            <p>Pesan hantaran, tumpeng, kue, snack box, nasi box, dan parsel dengan mudah. Pantau pesanan dan pembayaran dalam satu tempat.</p>
            <ul class="auth-aside-points">
                <li><span class="tick">✓</span> Katalog lengkap dengan harga transparan</li>
                <li><span class="tick">✓</span> Kapasitas harian terjamin, pesanan pasti diproses</li>
                <li><span class="tick">✓</span> Custom order sesuai tema acara Anda</li>
            </ul>
        </div>
        <div class="auth-aside-inner" style="font-size: .82rem; color: #a9c6b7;">
            &copy; {{ now()->year }} {{ setting('store_name', 'Dapur Selaras Rasa') }}
        </div>
    </aside>

    <main class="auth-main">
        <div class="auth-card">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-mark">DS</span>
                <span class="brand-text">
                    <strong>{{ setting('store_name', 'Dapur Selaras Rasa') }}</strong>
                    <span>{{ setting('brand_tagline', config('shop.brand.tagline')) }}</span>
                </span>
            </a>
            @include('partials.flash')
            @yield('content')
        </div>
    </main>
</div>
<script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
