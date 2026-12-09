@extends('layouts.customer')

@section('title', 'Pesanan Saya')
@section('breadcrumb', 'Transaksi')
@section('page_title', 'Pesanan Saya')

@section('content')
    <div class="toolbar">
        <form method="GET" action="{{ route('customer.orders.index') }}" class="flex gap-sm flex-wrap" style="flex:1">
            <input type="search" name="q" value="{{ request('q') }}" class="input" placeholder="Cari nomor pesanan..." style="min-width:200px">
            <select name="status" class="select" data-autosubmit>
                <option value="">Semua status</option>
                @foreach (config('shop.order_statuses') as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline btn-sm">Cari</button>
            @if (request()->hasAny(['q', 'status']))
                <a href="{{ route('customer.orders.index') }}" class="btn btn-ghost btn-sm">Reset</a>
            @endif
        </form>
        <a href="{{ route('products.index') }}" class="btn btn-primary btn-sm">+ Pesanan Baru</a>
    </div>

    @if ($orders->isEmpty())
        <x-empty-state title="Belum ada pesanan" text="Pesanan yang Anda buat akan tampil di sini." icon="🧾">
            <a href="{{ route('products.index') }}" class="btn btn-primary btn-sm">Lihat Menu</a>
        </x-empty-state>
    @else
        <div class="stack">
            @foreach ($orders as $order)
                <div class="card">
                    <div class="card-header">
                        <div>
                            <span class="mono font-semibold">{{ $order->order_number }}</span>
                            <div class="text-xs text-muted">{{ $order->created_at?->format('d M Y, H:i') }} • {{ $order->items->count() }} item</div>
                        </div>
                        <x-status-badge :status="$order->status" />
                    </div>
                    <div class="card-body" style="display:flex;justify-content:space-between;gap:1rem;flex-wrap:wrap;align-items:center">
                        <div class="text-sm">
                            <div><span class="text-muted">Tanggal acara:</span> <strong>{{ $order->event_date?->format('d M Y') ?? '-' }}</strong></div>
                            <div><span class="text-muted">Pengiriman:</span> {{ delivery_method_label($order->delivery_method) }} @if ($order->deliveryArea) • {{ $order->deliveryArea->name }} @endif</div>
                            <div><span class="text-muted">Pembayaran:</span> {{ payment_method_label($order->payment_method) }}</div>
                        </div>
                        <div style="text-align:right">
                            <div class="text-xs text-muted">Total</div>
                            <div class="text-lg font-bold" style="color:var(--brand-700)">{{ rupiah($order->total_amount) }}</div>
                            <div class="btn-group" style="margin-top:.4rem;justify-content:flex-end">
                                @if (! $order->isCod() && ! $order->isFullyPaid() && ! $order->isCancelled())
                                    <a href="{{ route('customer.payments.show', $order) }}" class="btn btn-accent btn-sm">Bayar</a>
                                @endif
                                <a href="{{ route('customer.orders.show', $order) }}" class="btn btn-outline btn-sm">Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        {{ $orders->links() }}
    @endif
@endsection
