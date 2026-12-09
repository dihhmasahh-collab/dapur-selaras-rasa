@extends('layouts.admin')

@section('title', 'Pelanggan ' . ($customer->user?->name ?? '#' . $customer->id))
@section('breadcrumb', 'Pelanggan / Detail')
@section('page_title', 'Profil Pelanggan')

@section('content')
    <div class="page-head">
        <div>
            <div class="flex-center gap-sm flex-wrap">
                <h1 style="font-size:1.3rem">{{ $customer->user?->name ?? 'Pelanggan #' . $customer->id }}</h1>
                @if ($customer->user && ! $customer->user->is_active)
                    <span class="badge badge-neutral">Nonaktif</span>
                @endif
            </div>
            <p>{{ $customer->user?->email ?? '-' }} • Bergabung {{ $customer->created_at?->format('d M Y') }}</p>
        </div>
        <a href="{{ route('admin.customers.index') }}" class="btn btn-ghost btn-sm">Kembali</a>
    </div>

    <div class="stat-grid mb-3">
        <div class="stat">
            <div class="stat-top"><span class="stat-label">Total Pesanan</span><span class="stat-ico">🧾</span></div>
            <div class="stat-value">{{ number_format($stats['orders']) }}</div>
        </div>
        <div class="stat stat-accent">
            <div class="stat-top"><span class="stat-label">Total Belanja</span><span class="stat-ico">💰</span></div>
            <div class="stat-value" style="font-size:1.3rem">{{ rupiah($stats['spent']) }}</div>
            <div class="stat-sub">Dari pesanan selesai</div>
        </div>
        <div class="stat stat-info">
            <div class="stat-top"><span class="stat-label">Custom Order</span><span class="stat-ico">🎨</span></div>
            <div class="stat-value">{{ number_format($stats['custom']) }}</div>
        </div>
        <div class="stat">
            <div class="stat-top"><span class="stat-label">Alamat Tersimpan</span><span class="stat-ico">📍</span></div>
            <div class="stat-value">{{ $customer->addresses->count() }}</div>
        </div>
    </div>

    <div class="grid" style="grid-template-columns:1.5fr .9fr;align-items:start;gap:1.25rem">
        <div class="stack">
            <div class="card">
                <div class="card-header"><h2>Pesanan Terakhir</h2></div>
                @if ($orders->isEmpty())
                    <div class="card-body text-sm text-muted">Belum ada pesanan.</div>
                @else
                    <div class="table-wrap" style="border:0">
                        <table class="table table-compact">
                            <thead>
                                <tr>
                                    <th>Nomor</th>
                                    <th>Acara</th>
                                    <th class="right">Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $order)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.orders.show', $order) }}" class="mono">{{ $order->order_number }}</a>
                                            <div class="text-xs text-muted">{{ $order->created_at?->format('d M Y') }}</div>
                                        </td>
                                        <td class="text-sm">{{ $order->event_date?->format('d M Y') ?? '-' }}</td>
                                        <td class="right">{{ rupiah($order->total_amount) }}</td>
                                        <td><x-status-badge :status="$order->status" /></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div class="card">
                <div class="card-header"><h2>Custom Order Terakhir</h2></div>
                @if ($customOrders->isEmpty())
                    <div class="card-body text-sm text-muted">Belum ada custom order.</div>
                @else
                    <div class="card-body">
                        <div class="stack">
                            @foreach ($customOrders as $custom)
                                <div class="flex-between gap-sm" style="padding-bottom:.6rem;border-bottom:1px solid var(--line)">
                                    <div>
                                        <a href="{{ route('admin.custom-orders.show', $custom) }}" class="font-semibold">{{ $custom->event_type }}</a>
                                        <div class="text-xs text-muted">{{ $custom->created_at?->format('d M Y') }} • {{ $custom->quantity }} unit</div>
                                    </div>
                                    <x-custom-status-badge :status="$custom->status" />
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="stack">
            <div class="card">
                <div class="card-header"><h2>Kontak</h2></div>
                <div class="card-body">
                    <dl class="dl">
                        <dt>Nama</dt><dd>{{ $customer->user?->name ?? '-' }}</dd>
                        <dt>Email</dt><dd>{{ $customer->user?->email ?? '-' }}</dd>
                        <dt>Telepon</dt><dd>{{ $customer->user?->phone ?? '-' }}</dd>
                        <dt>Tanggal lahir</dt><dd>{{ $customer->birth_date?->format('d M Y') ?? '-' }}</dd>
                    </dl>
                    @if ($customer->user?->phone)
                        <a href="{{ wa_url($customer->user->phone, 'Halo ' . $customer->user->name . ', kami dari Dapur Selaras Rasa.') }}"
                           target="_blank" rel="noopener" class="btn btn-success btn-sm btn-block mt-2">Hubungi via WhatsApp</a>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2>Alamat</h2></div>
                <div class="card-body">
                    @if ($customer->addresses->isEmpty())
                        <p class="text-sm text-muted mb-0">Belum ada alamat tersimpan.</p>
                    @else
                        <div class="stack">
                            @foreach ($customer->addresses as $address)
                                <div style="padding-bottom:.6rem;border-bottom:1px solid var(--line)">
                                    <div class="flex-between gap-sm">
                                        <strong class="text-sm">{{ $address->label ?: 'Alamat' }}</strong>
                                        @if ($address->is_default)<span class="badge badge-brand">Utama</span>@endif
                                    </div>
                                    <div class="text-sm">{{ $address->recipient_name }} • {{ $address->phone }}</div>
                                    <div class="text-xs text-muted">{{ $address->address_line }} {{ $address->postal_code }}</div>
                                    <div class="text-xs text-muted">{{ $address->deliveryArea?->name ?? '-' }}</div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
