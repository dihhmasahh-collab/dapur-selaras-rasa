@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('breadcrumb', 'Ringkasan')
@section('page_title', 'Dashboard')

@section('content')
    @php
        $maxChart = max(1, (int) collect($chartDays)->max('total'));
    @endphp

    <div class="stat-grid mb-3">
        <div class="stat">
            <div class="stat-top"><span class="stat-label">Pesanan Hari Ini</span><span class="stat-ico">🧾</span></div>
            <div class="stat-value">{{ number_format($stats['orders_today']) }}</div>
            <div class="stat-sub">{{ $stats['orders_pending'] }} menunggu pembayaran</div>
        </div>
        <div class="stat stat-info">
            <div class="stat-top"><span class="stat-label">Pesanan Aktif</span><span class="stat-ico">⏳</span></div>
            <div class="stat-value">{{ number_format($stats['orders_active']) }}</div>
            <div class="stat-sub">Belum selesai / batal</div>
        </div>
        <div class="stat stat-accent">
            <div class="stat-top"><span class="stat-label">Pendapatan 30 Hari</span><span class="stat-ico">💰</span></div>
            <div class="stat-value" style="font-size:1.3rem">{{ rupiah($stats['revenue_30d']) }}</div>
            <div class="stat-sub">Pembayaran terverifikasi</div>
        </div>
        <div class="stat stat-warn">
            <div class="stat-top"><span class="stat-label">Perlu Tindakan</span><span class="stat-ico">🔔</span></div>
            <div class="stat-value">{{ $stats['payments_pending'] + $stats['custom_pending'] }}</div>
            <div class="stat-sub">{{ $stats['payments_pending'] }} bukti bayar • {{ $stats['custom_pending'] }} custom order</div>
        </div>
    </div>

    <div class="grid" style="grid-template-columns:1.6fr 1fr;align-items:start;gap:1.25rem">
        <div class="stack">
            <div class="card">
                <div class="card-header">
                    <h2>Pesanan Terbaru</h2>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-ghost btn-sm">Lihat semua</a>
                </div>
                @if ($recentOrders->isEmpty())
                    <x-empty-state title="Belum ada pesanan" text="Pesanan masuk akan tampil di sini." icon="🧾" />
                @else
                    <div class="table-wrap" style="border:0">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>No. Pesanan</th>
                                    <th>Pelanggan</th>
                                    <th>Acara</th>
                                    <th class="right">Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentOrders as $order)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.orders.show', $order) }}" class="mono font-semibold">{{ $order->order_number }}</a>
                                            <div class="text-xs text-muted">{{ $order->created_at?->format('d M H:i') }}</div>
                                        </td>
                                        <td>{{ $order->customer?->user?->name ?? $order->recipient_name }}</td>
                                        <td>{{ $order->event_date?->format('d M Y') ?? '-' }}</td>
                                        <td class="right font-semibold">{{ rupiah($order->total_amount) }}</td>
                                        <td><x-status-badge :status="$order->status" /></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div class="card">
                <div class="card-header">
                    <h2>Pesanan 7 Hari Terakhir</h2>
                </div>
                <div class="card-body">
                    <div class="flex" style="align-items:flex-end;gap:.75rem;height:180px">
                        @foreach ($chartDays as $day)
                            <div style="flex:1;display:flex;flex-direction:column;align-items:center;justify-content:flex-end;height:100%;gap:.4rem">
                                <span class="text-xs font-semibold">{{ $day['total'] }}</span>
                                <div style="width:100%;max-width:42px;border-radius:8px 8px 3px 3px;background:{{ $day['total'] > 0 ? 'linear-gradient(180deg, var(--brand), var(--brand-700))' : 'var(--surface-alt)' }};height:{{ max(4, round($day['total'] / $maxChart * 100)) }}%"></div>
                                <span class="text-xs text-muted nowrap">{{ $day['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="stack">
            <div class="card">
                <div class="card-header">
                    <h2>Bukti Bayar Menunggu</h2>
                    <a href="{{ route('admin.payments.index', ['status' => 'pending']) }}" class="btn btn-ghost btn-sm">Semua</a>
                </div>
                <div class="card-body">
                    @if ($pendingPayments->isEmpty())
                        <p class="text-muted text-sm mb-0">Tidak ada bukti pembayaran yang menunggu. 🎉</p>
                    @else
                        <div class="stack">
                            @foreach ($pendingPayments as $payment)
                                <a href="{{ route('admin.payments.show', $payment) }}" class="flex-between gap-sm" style="padding:.55rem 0;border-bottom:1px solid var(--line)">
                                    <div style="min-width:0">
                                        <strong class="text-sm mono">{{ $payment->order?->order_number ?? '-' }}</strong>
                                        <div class="text-xs text-muted truncate">{{ $payment->order?->customer?->user?->name ?? 'Pelanggan' }}</div>
                                    </div>
                                    <div style="text-align:right;flex:none">
                                        <div class="text-sm font-semibold">{{ rupiah($payment->amount) }}</div>
                                        <div class="text-xs text-muted">{{ $payment->created_at?->diffForHumans() }}</div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2>Kapasitas Hampir Penuh</h2>
                    <a href="{{ route('admin.capacities.index') }}" class="btn btn-ghost btn-sm">Atur</a>
                </div>
                <div class="card-body">
                    @if ($lowCapacity->isEmpty())
                        <p class="text-muted text-sm mb-0">Tidak ada kapasitas kritis dalam 14 hari ke depan.</p>
                    @else
                        <div class="stack">
                            @foreach ($lowCapacity as $row)
                                @php($percent = $row->capacity_max > 0 ? round($row->reserved_units / $row->capacity_max * 100) : 0)
                                <div>
                                    <div class="flex-between text-sm">
                                        <strong>{{ $row->category?->name ?? 'Kategori' }}</strong>
                                        <span class="text-muted">{{ $row->date?->format('d M') }}</span>
                                    </div>
                                    <div style="height:7px;border-radius:999px;background:var(--surface-alt);margin-top:.35rem;overflow:hidden">
                                        <div style="height:100%;width:{{ min(100, $percent) }}%;background:{{ $percent >= 100 ? 'var(--danger)' : 'var(--warning)' }}"></div>
                                    </div>
                                    <div class="text-xs text-muted">{{ $row->reserved_units }} / {{ $row->capacity_max }} unit terpakai ({{ $percent }}%)</div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2>Produk Terlaris</h2></div>
                <div class="card-body">
                    @if ($topProducts->isEmpty())
                        <p class="text-muted text-sm mb-0">Belum ada penjualan.</p>
                    @else
                        <div class="stack">
                            @foreach ($topProducts as $product)
                                <div class="flex-between gap-sm">
                                    <span class="text-sm truncate">{{ $loop->iteration }}. {{ $product->product_name }}</span>
                                    <span class="text-xs text-muted nowrap">{{ (int) $product->qty }} terjual</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="stat-grid mt-3">
        <a href="{{ route('admin.customers.index') }}" class="stat" style="text-decoration:none;color:inherit">
            <div class="stat-top"><span class="stat-label">Total Pelanggan</span><span class="stat-ico">👥</span></div>
            <div class="stat-value">{{ number_format($stats['customers']) }}</div>
        </a>
        <a href="{{ route('admin.products.index') }}" class="stat" style="text-decoration:none;color:inherit">
            <div class="stat-top"><span class="stat-label">Total Produk</span><span class="stat-ico">🍽️</span></div>
            <div class="stat-value">{{ number_format($stats['products']) }}</div>
        </a>
        <a href="{{ route('admin.custom-orders.index') }}" class="stat stat-accent" style="text-decoration:none;color:inherit">
            <div class="stat-top"><span class="stat-label">Custom Order Menunggu</span><span class="stat-ico">🎨</span></div>
            <div class="stat-value">{{ number_format($stats['custom_pending']) }}</div>
        </a>
        <a href="{{ route('admin.payments.index') }}" class="stat stat-warn" style="text-decoration:none;color:inherit">
            <div class="stat-top"><span class="stat-label">Pembayaran Pending</span><span class="stat-ico">💳</span></div>
            <div class="stat-value">{{ number_format($stats['payments_pending']) }}</div>
        </a>
    </div>
@endsection
