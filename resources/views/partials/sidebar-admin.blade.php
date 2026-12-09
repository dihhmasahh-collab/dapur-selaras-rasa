@php
    $menu = [
        'Utama' => [
            ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => '▦', 'match' => 'admin.dashboard'],
        ],
        'Katalog' => [
            ['route' => 'admin.categories.index', 'label' => 'Kategori', 'icon' => '▤', 'match' => 'admin.categories.*'],
            ['route' => 'admin.products.index', 'label' => 'Produk', 'icon' => '▧', 'match' => 'admin.products.*'],
        ],
        'Penjualan' => [
            ['route' => 'admin.orders.index', 'label' => 'Pesanan', 'icon' => '🧾', 'match' => 'admin.orders.*', 'count' => $__pendingOrders ?? 0],
            ['route' => 'admin.payments.index', 'label' => 'Pembayaran', 'icon' => '💳', 'match' => 'admin.payments.*', 'count' => $__pendingPayments ?? 0],
            ['route' => 'admin.custom-orders.index', 'label' => 'Custom Order', 'icon' => '🎨', 'match' => 'admin.custom-orders.*', 'count' => $__waitingCustom ?? 0],
            ['route' => 'admin.reviews.index', 'label' => 'Ulasan', 'icon' => '★', 'match' => 'admin.reviews.*'],
        ],
        'Pelanggan' => [
            ['route' => 'admin.customers.index', 'label' => 'Pelanggan', 'icon' => '👥', 'match' => 'admin.customers.*'],
            ['route' => 'admin.users.index', 'label' => 'Pengguna', 'icon' => '🪪', 'match' => 'admin.users.*'],
        ],
        'Operasional' => [
            ['route' => 'admin.capacities.index', 'label' => 'Kapasitas Harian', 'icon' => '📅', 'match' => 'admin.capacities.*'],
            ['route' => 'admin.blocked-dates.index', 'label' => 'Tanggal Libur', 'icon' => '🚫', 'match' => 'admin.blocked-dates.*'],
            ['route' => 'admin.delivery-areas.index', 'label' => 'Area Pengiriman', 'icon' => '🚚', 'match' => 'admin.delivery-areas.*'],
        ],
        'Marketing' => [
            ['route' => 'admin.vouchers.index', 'label' => 'Voucher', 'icon' => '🎟️', 'match' => 'admin.vouchers.*'],
            ['route' => 'admin.promotions.index', 'label' => 'Promo', 'icon' => '📣', 'match' => 'admin.promotions.*'],
            ['route' => 'admin.banners.index', 'label' => 'Banner', 'icon' => '🖼️', 'match' => 'admin.banners.*'],
            ['route' => 'admin.galleries.index', 'label' => 'Galeri', 'icon' => '📷', 'match' => 'admin.galleries.*'],
            ['route' => 'admin.testimonials.index', 'label' => 'Testimoni', 'icon' => '💬', 'match' => 'admin.testimonials.*'],
            ['route' => 'admin.faqs.index', 'label' => 'FAQ', 'icon' => '❓', 'match' => 'admin.faqs.*'],
        ],
        'Sistem' => [
            ['route' => 'admin.reports.index', 'label' => 'Laporan', 'icon' => '📊', 'match' => 'admin.reports.*'],
            ['route' => 'admin.notifications.index', 'label' => 'Notifikasi', 'icon' => '🔔', 'match' => 'admin.notifications.*'],
            ['route' => 'admin.settings.index', 'label' => 'Pengaturan', 'icon' => '⚙️', 'match' => 'admin.settings.*'],
            ['route' => 'admin.audit-logs.index', 'label' => 'Audit Log', 'icon' => '📋', 'match' => 'admin.audit-logs.*'],
        ],
    ];
@endphp

<aside class="sidebar" data-sidebar>
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand brand">
        <span class="brand-mark">DS</span>
        <span class="brand-text">
            <strong>{{ setting('store_name', 'Dapur Selaras Rasa') }}</strong>
            <span>Panel Admin</span>
        </span>
    </a>

    @foreach ($menu as $group => $links)
        <div class="sidebar-group">
            <div class="sidebar-group-title">{{ $group }}</div>
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}" class="sidebar-link {{ request()->routeIs($link['match']) ? 'is-active' : '' }}">
                    <span class="ico">{{ $link['icon'] }}</span>
                    <span>{{ $link['label'] }}</span>
                    @if (! empty($link['count']))
                        <span class="count">{{ $link['count'] }}</span>
                    @endif
                </a>
            @endforeach
        </div>
    @endforeach

    <div class="sidebar-foot">
        <div class="sidebar-user">
            <span class="avatar avatar-dark">{{ initials(auth()->user()->name) }}</span>
            <div class="meta">
                <strong>{{ auth()->user()->name }}</strong>
                <span>Administrator</span>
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
