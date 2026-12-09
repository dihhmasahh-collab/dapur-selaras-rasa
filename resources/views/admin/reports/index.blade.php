@extends('layouts.admin')

@section('title', 'Laporan')
@section('breadcrumb', 'Sistem')
@section('page_title', 'Laporan Penjualan')

@section('content')
    @php
        $stageLabels = ['full' => 'Pembayaran Penuh', 'dp' => 'DP', 'settlement' => 'Pelunasan'];
    @endphp

    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.index') }}" class="toolbar" style="margin-bottom:0">
                <div class="form-group" style="margin:0">
                    <label for="from" class="text-xs text-muted">Dari tanggal</label>
                    <input id="from" type="date" name="from" value="{{ $from }}" class="input">
                </div>
                <div class="form-group" style="margin:0">
                    <label for="to" class="text-xs text-muted">Sampai tanggal</label>
                    <input id="to" type="date" name="to" value="{{ $to }}" class="input">
                </div>
                <div class="form-group" style="margin:0">
                    <label for="status" class="text-xs text-muted">Status</label>
                    <select id="status" name="status" class="select">
                        <option value="">Semua status</option>
                        @foreach (config('shop.order_statuses') as $value => $label)
                            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="btn-group" style="align-self:flex-end">
                    <button type="submit" class="btn btn-primary btn-sm">Terapkan</button>
                    <a href="{{ route('admin.reports.export', request()->only(['from', 'to', 'status'])) }}" class="btn btn-outline btn-sm">Ekspor CSV</a>
                </div>
            </form>
        </div>
    </div>

    <div class="stat-grid mb-3">
        <div class="stat">
            <div class="stat-top"><span class="stat-label">Total Pesanan</span><span class="stat-ico">🧾</span></div>
            <div class="stat-value">{{ number_format($summary['orders']) }}</div>
            <div class="stat-sub">{{ $summary['completed'] }} selesai • {{ $summary['cancelled'] }} batal</div>
        </div>
        <div class="stat stat-accent">
            <div class="stat-top"><span class="stat-label">Nilai Pesanan</span><span class="stat-ico">💰</span></div>
            <div class="stat-value" style="font-size:1.3rem">{{ rupiah($summary['gross']) }}</div>
            <div class="stat-sub">Tanpa pesanan dibatalkan</div>
        </div>
        <div class="stat stat-info">
            <div class="stat-top"><span class="stat-label">Terbayar</span><span class="stat-ico">✅</span></div>
            <div class="stat-value" style="font-size:1.3rem">{{ rupiah($summary['paid']) }}</div>
            <div class="stat-sub">Akumulasi pembayaran terverifikasi</div>
        </div>
        <div class="stat stat-warn">
            <div class="stat-top"><span class="stat-label">Sisa Tagihan</span><span class="stat-ico">⏳</span></div>
            <div class="stat-value" style="font-size:1.3rem">{{ rupiah(max(0, $summary['gross'] - $summary['paid'])) }}</div>
            <div class="stat-sub">Belum terbayar</div>
        </div>
    </div>

    <div class="grid" style="grid-template-columns:1.5fr .9fr;align-items:start;gap:1.25rem">
        <div class="card">
            <div class="card-header">
                <h2>Daftar Pesanan</h2>
                <span class="text-sm text-muted">{{ $rows->count() }} baris</span>
            </div>
            @if ($rows->isEmpty())
                <div class="card-body text-sm text-muted">Tidak ada pesanan pada rentang tanggal ini.</div>
            @else
                <div class="table-wrap" style="border:0">
                    <table class="table table-compact">
                        <thead>
                            <tr>
                                <th>Nomor</th>
                                <th>Pelanggan</th>
                                <th>Acara</th>
                                <th class="right">Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $row)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.orders.show', $row) }}" class="mono">{{ $row->order_number }}</a>
                                        <div class="text-xs text-muted">{{ $row->created_at?->format('d M Y') }}</div>
                                    </td>
                                    <td class="text-sm">{{ $row->recipient_name }}</td>
                                    <td class="text-sm">{{ $row->event_date?->format('d M Y') ?? '-' }}</td>
                                    <td class="right">{{ rupiah($row->total_amount) }}</td>
                                    <td><x-status-badge :status="$row->status" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="stack">
            <div class="card">
                <div class="card-header"><h2>Produk Terlaris</h2></div>
                <div class="card-body">
                    @if ($topProducts->isEmpty())
                        <p class="text-sm text-muted mb-0">Belum ada penjualan.</p>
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

            <div class="card">
                <div class="card-header"><h2>Pembayaran Terverifikasi</h2></div>
                <div class="card-body">
                    @if ($paymentBreakdown->isEmpty())
                        <p class="text-sm text-muted mb-0">Belum ada pembayaran terverifikasi.</p>
                    @else
                        <div class="stack">
                            @foreach ($paymentBreakdown as $payment)
                                <div class="flex-between gap-sm">
                                    <div>
                                        <strong class="text-sm">{{ $stageLabels[$payment->stage] ?? $payment->stage }}</strong>
                                        <div class="text-xs text-muted">{{ $payment->total }} pembayaran</div>
                                    </div>
                                    <span class="font-semibold">{{ rupiah($payment->amount) }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
