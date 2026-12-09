@extends('layouts.admin')

@section('title', 'Pesanan')
@section('breadcrumb', 'Penjualan')
@section('page_title', 'Pesanan')

@section('content')
    <form method="GET" action="{{ route('admin.orders.index') }}" class="toolbar">
        <input type="search" name="q" value="{{ request('q') }}" class="input" placeholder="No. pesanan / penerima / telepon">
        <select name="status" class="select" data-autosubmit>
            <option value="">Semua status</option>
            @foreach (config('shop.order_statuses') as $value => $label)
                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="payment_method" class="select" data-autosubmit>
            <option value="">Semua pembayaran</option>
            @foreach (config('shop.payment_methods') as $value => $label)
                <option value="{{ $value }}" @selected(request('payment_method') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <input type="date" name="from" value="{{ request('from') }}" class="input" title="Acara dari">
        <input type="date" name="to" value="{{ request('to') }}" class="input" title="Acara sampai">
        <button type="submit" class="btn btn-outline btn-sm">Terapkan</button>
        @if (request()->hasAny(['q', 'status', 'payment_method', 'from', 'to']))
            <a href="{{ route('admin.orders.index') }}" class="btn btn-ghost btn-sm">Reset</a>
        @endif
        <span class="text-sm text-muted" style="margin-left:auto">{{ $orders->total() }} pesanan</span>
    </form>

    @if ($orders->isEmpty())
        <x-empty-state title="Belum ada pesanan" text="Pesanan pelanggan akan muncul di sini." icon="🧾" />
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Tanggal Acara</th>
                        <th class="right">Total</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                        <th class="right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}" class="mono font-semibold">{{ $order->order_number }}</a>
                                <div class="text-xs text-muted">{{ $order->created_at?->format('d M Y, H:i') }}</div>
                            </td>
                            <td>
                                <div class="text-sm">{{ $order->customer?->user?->name ?? $order->recipient_name }}</div>
                                <div class="text-xs text-muted">{{ $order->recipient_phone }}</div>
                            </td>
                            <td>
                                <div class="text-sm">{{ $order->event_date?->format('d M Y') ?? '-' }}</div>
                                <div class="text-xs text-muted">{{ delivery_method_label($order->delivery_method) }}</div>
                            </td>
                            <td class="right">
                                <div class="font-semibold">{{ rupiah($order->total_amount) }}</div>
                                @if ($order->remainingAmount() > 0 && ! $order->isCancelled())
                                    <div class="text-xs" style="color:var(--danger)">Sisa {{ rupiah($order->remainingAmount()) }}</div>
                                @endif
                            </td>
                            <td>
                                <div class="text-sm">{{ payment_method_label($order->payment_method) }}</div>
                                @if ($order->latestPayment)
                                    <span class="badge badge-{{ match ($order->latestPayment->status) { 'pending' => 'warning', 'verified' => 'success', 'rejected' => 'danger', default => 'neutral' } }}">
                                        {{ ucfirst($order->latestPayment->status) }}
                                    </span>
                                @else
                                    <span class="text-xs text-muted">Belum ada</span>
                                @endif
                            </td>
                            <td><x-status-badge :status="$order->status" /></td>
                            <td class="right">
                                <div class="row-actions">
                                    @if ($order->latestPayment && $order->latestPayment->isPending())
                                        <a href="{{ route('admin.payments.show', $order->latestPayment) }}" class="btn btn-accent btn-xs">Verifikasi</a>
                                    @endif
                                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline btn-xs">Detail</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $orders->links('partials.pagination') }}
    @endif
@endsection
