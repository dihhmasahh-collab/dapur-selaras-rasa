<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Akun') — {{ setting('store_name', 'Dapur Selaras Rasa') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    @include('partials.fonts')
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('head')
</head>
<body>
@php
    $__user = auth()->user();
    $__unread = $__user->appNotifications()->whereNull('read_at')->count();
@endphp
<div class="sidebar-backdrop" data-sidebar-backdrop></div>
<div class="shell">
    @include('partials.sidebar-customer')

    <div class="main">
        <div class="topbar">
            <button class="btn btn-icon btn-outline sidebar-toggle" type="button" data-sidebar-toggle aria-label="Buka menu">☰</button>
            <div>
                <div class="breadcrumb">@yield('breadcrumb', 'Area Pelanggan')</div>
                <h1>@yield('page_title', 'Dashboard')</h1>
            </div>
            <div class="topbar-actions">
                <a href="{{ route('home') }}" class="btn btn-ghost btn-sm" title="Kembali ke situs">Situs</a>
                <a href="{{ route('customer.notifications.index') }}" class="btn btn-icon btn-outline" title="Notifikasi" style="position:relative">
                    🔔
                    @if ($__unread > 0)
                        <span class="badge badge-danger" style="position:absolute;top:-6px;right:-6px">{{ $__unread }}</span>
                    @endif
                </a>
                <a href="{{ route('customer.cart') }}" class="btn btn-outline btn-sm">Keranjang</a>
            </div>
        </div>

        <div class="content">
            @include('partials.flash')
            @yield('content')
        </div>
    </div>
</div>
<script src="{{ asset('js/app.js') }}" defer></script>
@stack('scripts')
</body>
</html>
