<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Terjadi Kesalahan') — {{ config('shop.brand.name', 'Dapur Selaras Rasa') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    @include('partials.fonts')
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        .error-page { min-height: 100vh; display: grid; place-items: center; padding: 2rem 1rem; background: var(--surface-alt, #f5f7f5); }
        .error-card { width: 100%; max-width: 540px; background: #fff; border: 1px solid var(--line, #e3e8e4); border-radius: 18px; padding: 2.6rem 2rem; text-align: center; box-shadow: 0 18px 40px -28px rgba(0,0,0,.4); }
        .error-code { font-size: 4.4rem; font-weight: 800; line-height: 1; letter-spacing: -.03em; color: var(--brand, #2f7d63); margin: 0; }
        .error-card h1 { font-size: 1.35rem; margin: .9rem 0 .4rem; }
        .error-card p { color: var(--muted, #667069); margin: 0 auto 1.6rem; max-width: 38ch; }
        .error-brand { display: inline-flex; align-items: center; gap: .6rem; margin-bottom: 1.4rem; font-weight: 700; color: var(--ink, #1d2621); text-decoration: none; }
        .error-brand .brand-mark { display: inline-grid; place-items: center; width: 2.4rem; height: 2.4rem; border-radius: 12px; background: var(--brand, #2f7d63); color: #fff; font-size: .85rem; }
        .error-actions { display: flex; gap: .6rem; justify-content: center; flex-wrap: wrap; }
    </style>
</head>
<body>
    <main class="error-page">
        <div class="error-card">
            <a href="{{ url('/') }}" class="error-brand">
                <span class="brand-mark">DS</span>
                <span>{{ config('shop.brand.name', 'Dapur Selaras Rasa') }}</span>
            </a>

            <p class="error-code">@yield('code', '500')</p>
            <h1>@yield('heading', 'Terjadi Kesalahan')</h1>
            <p>@yield('message', 'Maaf, terjadi kendala saat memproses permintaan Anda.')</p>

            <div class="error-actions">
                <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke Beranda</a>
                @hasSection('secondary')
                    @yield('secondary')
                @else
                    <a href="javascript:history.back()" class="btn btn-outline">Halaman Sebelumnya</a>
                @endif
            </div>
        </div>
    </main>
</body>
</html>
