@php
    $menu = [
        ['route' => 'customer.dashboard', 'label' => 'Dashboard', 'icon' => '▦', 'match' => 'customer.dashboard'],
        ['route' => 'customer.orders.index', 'label' => 'Pesanan Saya', 'icon' => '🧾', 'match' => 'customer.orders.*'],
        ['route' => 'customer.custom-orders.index', 'label' => 'Custom Order', 'icon' => '🎨', 'match' => 'customer.custom-orders.*'],
        ['route' => 'customer.cart', 'label' => 'Keranjang', 'icon' => '🛒', 'match' => 'customer.cart'],
        ['route' => 'customer.wishlist.index', 'label' => 'Wishlist', 'icon' => '♥', 'match' => 'customer.wishlist.*'],
        ['route' => 'customer.addresses.index', 'label' => 'Alamat', 'icon' => '📍', 'match' => 'customer.addresses.*'],
        ['route' => 'customer.profile.edit', 'label' => 'Profil', 'icon' => '🪪', 'match' => 'customer.profile.*'],
        ['route' => 'customer.notifications.index', 'label' => 'Notifikasi', 'icon' => '🔔', 'match' => 'customer.notifications.*', 'count' => $__unread ?? 0],
    ];
@endphp

<aside class="sidebar" data-sidebar>
    <a href="{{ route('customer.dashboard') }}" class="sidebar-brand brand">
        <span class="brand-mark">DS</span>
        <span class="brand-text">
            <strong>{{ setting('store_name', 'Dapur Selaras Rasa') }}</strong>
            <span>Area Pelanggan</span>
        </span>
    </a>

    <div class="sidebar-group">
        <div class="sidebar-group-title">Menu</div>
        @foreach ($menu as $link)
            <a href="{{ route($link['route']) }}" class="sidebar-link {{ request()->routeIs($link['match']) ? 'is-active' : '' }}">
                <span class="ico">{{ $link['icon'] }}</span>
                <span>{{ $link['label'] }}</span>
                @if (! empty($link['count']))
                    <span class="count">{{ $link['count'] }}</span>
                @endif
            </a>
        @endforeach
    </div>

    <div class="sidebar-group">
        <div class="sidebar-group-title">Jelajahi</div>
        <a href="{{ route('products.index') }}" class="sidebar-link"><span class="ico">▧</span> Katalog</a>
        <a href="{{ route('promotions.index') }}" class="sidebar-link"><span class="ico">🎟️</span> Promo</a>
        <a href="{{ route('home') }}" class="sidebar-link"><span class="ico">⌂</span> Halaman Utama</a>
    </div>

    <div class="sidebar-foot">
        <div class="sidebar-user">
            <span class="avatar avatar-dark">{{ initials(auth()->user()->name) }}</span>
            <div class="meta">
                <strong>{{ auth()->user()->name }}</strong>
                <span>{{ auth()->user()->email }}</span>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="margin-top:.4rem">
            @csrf
            <button type="submit" class="sidebar-link" style="width:100%;border:0;background:transparent;cursor:pointer">
                <span class="ico">↩</span> Keluar
            </button>
        </form>
    </div>
</aside>
