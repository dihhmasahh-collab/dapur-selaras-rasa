@extends('layouts.admin')

@section('title', 'Pembayaran')
@section('breadcrumb', 'Penjualan')
@section('page_title', 'Pembayaran')

@section('content')
    <form method="GET" action="{{ route('admin.payments.index') }}" class="toolbar">
        <input type="search" name="q" value="{{ request('q') }}" class="input" placeholder="Cari nomor pesanan...">
        <select name="status" class="select" data-autosubmit>
            <option value="">Semua status</option>
            <option value="pending" @selected(request('status') === 'pending')>Menunggu Verifikasi</option>
            <option value="verified" @selected(request('status') === 'verified')>Terverifikasi</option>
            <option value="rejected" @selected(request('status') === 'rejected')>Ditolak</option>
        </select>
        <button type="submit" class="btn btn-outline btn-sm">Cari</button>
        @if (request()->hasAny(['q', 'status']))
            <a href="{{ route('admin.payments.index') }}" class="btn btn-ghost btn-sm">Reset</a>
        @endif
        <span class="text-sm text-muted" style="margin-left:auto">{{ $payments->total() }} pembayaran</span>
    </form>

    @if ($payments->isEmpty())
        <x-empty-state title="Belum ada pembayaran" text="Bukti pembayaran dari pelanggan akan muncul di sini." icon="💳" />
    @else
        @php($stageLabels = ['full' => 'Pembayaran Penuh', 'dp' => 'DP', 'settlement' => 'Pelunasan'])
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Dikirim</th>
                        <th>Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Tahap</th>
                        <th class="right">Nominal</th>
                        <th>Status</th>
                        <th class="right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($payments as $payment)
                        <tr>
                            <td>
                                <div class="text-sm">{{ $payment->created_at?->format('d M Y') }}</div>
                                <div class="text-xs text-muted">{{ $payment->created_at?->format('H:i') }}</div>
                            </td>
                            <td>
                                @if ($payment->order)
                                    <a href="{{ route('admin.orders.show', $payment->order) }}" class="mono font-semibold">{{ $payment->order->order_number }}</a>
                                    <div class="text-xs text-muted">{{ $payment->order->status ? status_label($payment->order->status) : '-' }}</div>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $payment->order?->customer?->user?->name ?? $payment->order?->recipient_name ?? '-' }}</td>
                            <td>{{ $stageLabels[$payment->stage] ?? $payment->stage }}</td>
                            <td class="right font-semibold">{{ rupiah($payment->amount) }}</td>
                            <td>
                                @if ($payment->status === 'pending')
                                    <span class="badge badge-warning">Menunggu</span>
                                @elseif ($payment->status === 'verified')
                                    <span class="badge badge-success">Terverifikasi</span>
                                @elseif ($payment->status === 'rejected')
                                    <span class="badge badge-danger">Ditolak</span>
                                @else
                                    <span class="badge badge-neutral">{{ $payment->status }}</span>
                                @endif
                            </td>
                            <td class="right">
                                <a href="{{ route('admin.payments.show', $payment) }}" class="btn btn-outline btn-xs">
                                    {{ $payment->isPending() ? 'Verifikasi' : 'Detail' }}
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $payments->links('partials.pagination') }}
    @endif
@endsection
