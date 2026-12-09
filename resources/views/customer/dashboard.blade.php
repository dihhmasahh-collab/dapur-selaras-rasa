@extends('layouts.customer')

@section('title', 'Dashboard Pelanggan')
@section('breadcrumb', 'Area Pelanggan')
@section('page_title', 'Dashboard')

@section('content')
    <div class="card card-pad mb-3" style="background:linear-gradient(135deg,var(--espresso),var(--brand));color:var(--cream);border:0">
        <div class="flex-between flex-wrap gap">
            <div>
                <span class="badge" style="background:rgba(246,236,221,.16);color:#fff">Selamat datang</span>
                <h2 style="color:#fff;margin:.5rem 0 .2rem">Halo, {{ $customer->user->name }}</h2>
                <p style="margin:0;color:#e4d3c2">Kelola pesanan, custom order, dan pembayaran Anda di satu tempat.</p>
            </div>
            <div class="btn-group">
                <a href="{{ route('products.index') }}" class="btn btn-white">Pesan Menu</a>
                <a href="{{ route('customer.custom-orders.create') }}" class="btn btn-accent">Custom Order</a>
            </div>
        </div>
    </div>

    <div class="stat-grid mb-3">
        <div class="stat">
            <div class="stat-top"><span class="stat-label">Total Pesanan</span><span class="stat-ico">🧾</span></div>
            <div class="stat-value">{{ $stats['total'] }}</div>
            <div class="stat-sub">Sepanjang waktu</div>
        </div>
        <div class="stat stat-info">
            <div class="stat-top"><span class="stat-label">Pesanan Aktif</span><span class="stat-ico">⏳</span></div>
            <div class="stat-value">{{ $stats['active'] }}</div>
            <div class="stat-sub">Sedang diproses</div>
        </div>
        <div class="stat stat-accent">
            <div class="stat-top"><span class="stat-label">Selesai</span><span class="stat-ico">✓</span></div>
            <div class="stat-value">{{ $stats['completed'] }}</div>
            <div class="stat-sub">Pesanan tuntas</div>
        </div>
        <div class="stat stat-warn">
            <div class="stat-top"><span class="stat-label">Custom Order</span><span class="stat-ico">🎨</span></div>
            <div class="stat-value">{{ $stats['custom'] }}</div>
            <div class="stat-sub">Total pengajuan</div>
        </div>
    </div>

    <div class="grid" style="grid-template-columns:1.6fr 1fr;align-items:start;gap:1.25rem">
        <div class="card">
            <div class="card-header">
                <h2>Pesanan Terbaru</h2>
                <a href="{{ route('customer.orders.index') }}" class="btn btn-ghost btn-sm">Lihat semua</a>
            </div>
            @if ($recentOrders->isEmpty())
                <x-empty-state title="Belum ada pesanan" text="Mulai pesan menu favorit Anda." icon="🧾">
                    <a href="{{ route('products.index') }}" class="btn btn-primary btn-sm">Lihat Menu</a>
                </x-empty-state>
            @else
                <div class="table-wrap" style="border:0">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No. Pesanan</th>
                                <th>Tanggal Acara</th>
                                <th class="right">Total</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentOrders as $order)
                                <tr>
                                    <td><span class="mono">{{ $order->order_number }}</span></td>
                                    <td>{{ $order->event_date?->format('d M Y') ?? '-' }}</td>
                                    <td class="right font-semibold">{{ rupiah($order->total_amount) }}</td>
                                    <td><x-status-badge :status="$order->status" /></td>
                                    <td class="right">
                                        <a href="{{ route('customer.orders.show', $order) }}" class="btn btn-outline btn-xs">Detail</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="stack">
            <div class="card">
                <div class="card-header"><h2>Custom Order Aktif</h2></div>
                <div class="card-body">
                    @if ($activeCustom->isEmpty())
                        <p class="text-muted text-sm mb-1">Tidak ada custom order aktif.</p>
                        <a href="{{ route('customer.custom-orders.create') }}" class="btn btn-outline btn-sm">Ajukan Custom Order</a>
                    @else
                        <div class="stack">
                            @foreach ($activeCustom as $custom)
                                <a href="{{ route('customer.custom-orders.show', $custom) }}" class="flex-between" style="gap:.5rem;padding:.6rem 0;border-bottom:1px solid var(--line)">
                                    <div>
                                        <strong class="text-sm" style="display:block">{{ $custom->event_type }}</strong>
                                        <span class="text-xs text-muted">{{ $custom->event_date?->format('d M Y') ?? 'Tanggal menyusul' }}</span>
                                    </div>
                                    <x-custom-status-badge :status="$custom->status" />
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="card card-pad">
                <h3 style="font-size:1rem">Pintasan</h3>
                <div class="stack" style="margin-top:.6rem">
                    <a href="{{ route('customer.cart') }}" class="flex-between text-sm"><span>🛒 Keranjang</span><span class="text-muted">›</span></a>
                    <a href="{{ route('customer.wishlist.index') }}" class="flex-between text-sm"><span>♥ Wishlist ({{ $wishlistCount }})</span><span class="text-muted">›</span></a>
                    <a href="{{ route('customer.notifications.index') }}" class="flex-between text-sm"><span>🔔 Notifikasi @if ($unread > 0)<span class="badge badge-danger">{{ $unread }}</span>@endif</span><span class="text-muted">›</span></a>
                    <a href="{{ route('customer.addresses.index') }}" class="flex-between text-sm"><span>📍 Alamat</span><span class="text-muted">›</span></a>
                </div>
            </div>
        </div>
    </div>
@endsection
