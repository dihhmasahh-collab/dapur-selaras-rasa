<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dokumen') — {{ setting('store_name', 'Dapur Selaras Rasa') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body style="background:#fff;">
    <div class="container" style="padding-block: 1.5rem;">
        <div class="no-print" style="margin-bottom: 1rem; display:flex; gap:.5rem; justify-content:flex-end;">
            <button type="button" class="btn btn-outline btn-sm" onclick="window.print()">Cetak</button>
            <a href="{{ url()->previous() }}" class="btn btn-ghost btn-sm">Kembali</a>
        </div>
        @yield('content')
    </div>
</body>
</html>
