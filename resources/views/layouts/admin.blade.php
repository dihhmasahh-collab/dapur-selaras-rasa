<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — {{ setting('store_name', 'Dapur Selaras Rasa') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    @include('partials.fonts')
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('head')
</head>
<body>
@php
    $__user = auth()->user();
    $__unread = $__user->appNotifications()->whereNull('read_at')->count();
    $__pendingPayments = \App\Models\Payment::query()->where('status', 'pending')->count();
    $__pendingOrders = \App\Models\Order::query()->where('status', 'menunggu_pembayaran')->count();
    $__waitingCustom = \App\Models\CustomOrder::query()->where('status', \App\Models\CustomOrder::WAITING)->count();
@endphp
<div class="sidebar-backdrop" data-sidebar-backdrop></div>
<div class="shell">
    @include('partials.sidebar-admin')

    <div class="main">
        <div class="topbar">
            <button class="btn btn-icon btn-outline sidebar-toggle" type="button" data-sidebar-toggle aria-label="Buka menu">☰</button>
            <div>
                <div class="breadcrumb">@yield('breadcrumb', 'Admin')</div>
                <h1>@yield('page_title', 'Dashboard')</h1>
            </div>
            <div class="topbar-actions">
                <a href="{{ route('home') }}" class="btn btn-ghost btn-sm" title="Lihat situs" target="_blank" rel="noopener">Lihat Situs</a>
                <a href="{{ route('admin.notifications.index') }}" class="btn btn-icon btn-outline" title="Notifikasi" style="position:relative">
                    🔔
                    @if ($__unread > 0)
                        <span class="badge badge-danger" style="position:absolute;top:-6px;right:-6px">{{ $__unread }}</span>
                    @endif
                </a>
                <div class="dropdown">
                    <button type="button" class="btn btn-outline btn-sm" data-dropdown-toggle="#admin-user-menu">
                        {{ initials($__user->name) }} {{ $__user->name }}
                    </button>
                    <div class="dropdown-menu" id="admin-user-menu">
                        <a href="{{ route('admin.settings.index') }}" class="dropdown-item">⚙️ Pengaturan</a>
                        <a href="{{ route('admin.audit-logs.index') }}" class="dropdown-item">📋 Audit Log</a>
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">Keluar</button>
                        </form>
                    </div>
                </div>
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
