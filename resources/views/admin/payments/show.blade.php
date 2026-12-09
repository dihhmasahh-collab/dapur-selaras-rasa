@extends('layouts.admin')

@section('title', 'Pembayaran #' . $payment->id)
@section('breadcrumb', 'Penjualan / Pembayaran')
@section('page_title', 'Detail Pembayaran')

@section('content')
    @php
        $stageLabels = ['full' => 'Pembayaran Penuh', 'dp' => 'DP', 'settlement' => 'Pelunasan'];
        $tone = match ($payment->status) { 'pending' => 'warning', 'verified' => 'success', 'rejected' => 'danger', default => 'neutral' };
        $label = match ($payment->status) { 'pending' => 'Menunggu Verifikasi', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak', default => $payment->status };
    @endphp

    <div class="page-head">
        <div>
            <div class="flex-center gap-sm flex-wrap">
                <h1 style="font-size:1.3rem">Pembayaran #{{ $payment->id }}</h1>
                <span class="badge badge-{{ $tone }}">{{ $label }}</span>
            </div>
            <p>{{ $stageLabels[$payment->stage] ?? $payment->stage }} • {{ rupiah($payment->amount) }}</p>
        </div>
        <a href="{{ route('admin.payments.index') }}" class="btn btn-ghost btn-sm">Kembali</a>
    </div>

    <div class="grid" style="grid-template-columns:1.3fr .9fr;align-items:start;gap:1.25rem">
        <div class="stack">
            <div class="card">
                <div class="card-header"><h2>Bukti Pembayaran</h2></div>
                <div class="card-body">
                    @if ($payment->proof_path)
                        <div class="mb-2">
                            <img src="{{ route('files.payment', $payment) }}" alt="Bukti pembayaran"
                                 style="max-width:100%;border-radius:10px;border:1px solid var(--line)"
                                 onerror="this.style.display='none'">
                        </div>
                        <a href="{{ route('files.payment', $payment) }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm">Buka bukti di tab baru</a>
                    @else
                        <div class="alert alert-info" style="margin:0">
                            <span class="alert-icon">i</span>
                            <div>Pembayaran ini tidak memiliki file bukti (mis. pelunasan COD).</div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2>Data Pembayaran</h2></div>
                <div class="card-body">
                    <dl class="dl">
                        <dt>Pesanan</dt>
                        <dd>
                            @if ($payment->order)
                                <a href="{{ route('admin.orders.show', $payment->order) }}" class="mono">{{ $payment->order->order_number }}</a>
                            @else
                                -
                            @endif
                        </dd>
                        <dt>Pelanggan</dt>
                        <dd>
                            @if ($payment->order?->customer)
                                <a href="{{ route('admin.customers.show', $payment->order->customer) }}">{{ $payment->order->customer->user?->name ?? 'Pelanggan' }}</a>
                            @else
                                {{ $payment->order?->recipient_name ?? '-' }}
                            @endif
                        </dd>
                        <dt>Metode</dt><dd>{{ payment_method_label($payment->method) }}</dd>
                        <dt>Tahap</dt><dd>{{ $stageLabels[$payment->stage] ?? $payment->stage }}</dd>
                        <dt>Nominal</dt><dd>{{ rupiah($payment->amount) }}</dd>
                        <dt>Dibayar pada</dt><dd>{{ $payment->paid_at?->format('d M Y, H:i') ?? '-' }}</dd>
                        <dt>Dikirim pada</dt><dd>{{ $payment->created_at?->format('d M Y, H:i') ?? '-' }}</dd>
                        <dt>Diverifikasi oleh</dt><dd>{{ $payment->verifiedBy?->name ?? '-' }}</dd>
                        <dt>Diverifikasi pada</dt><dd>{{ $payment->verified_at?->format('d M Y, H:i') ?? '-' }}</dd>
                    </dl>
                    @if ($payment->rejection_reason)
                        <hr>
                        <div class="alert alert-danger" style="margin:0">
                            <span class="alert-icon">!</span>
                            <div><strong>Alasan penolakan:</strong> {{ $payment->rejection_reason }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="stack">
            @if ($payment->isPending())
                <div class="card" style="border-color:var(--brand)">
                    <div class="card-header"><h2>Verifikasi</h2></div>
                    <div class="card-body">
                        <p class="text-sm text-muted">Pastikan nominal dan bukti sesuai sebelum memverifikasi. Tindakan ini menambah jumlah dibayar pesanan.</p>
                        <form method="POST" action="{{ route('admin.payments.verify', $payment) }}" data-confirm="Verifikasi pembayaran {{ rupiah($payment->amount) }}?">
                            @csrf
                            <button type="submit" class="btn btn-success btn-block">Verifikasi Pembayaran</button>
                        </form>

                        <hr>
                        <form method="POST" action="{{ route('admin.payments.reject', $payment) }}" data-confirm="Tolak pembayaran ini?">
                            @csrf
                            <div class="form-group">
                                <label for="rejection_reason">Alasan penolakan <span class="req">*</span></label>
                                <textarea id="rejection_reason" name="rejection_reason" class="textarea" rows="2" required minlength="3" maxlength="500" placeholder="Contoh: nominal tidak sesuai"></textarea>
                            </div>
                            <button type="submit" class="btn btn-danger btn-block">Tolak Pembayaran</button>
                        </form>
                    </div>
                </div>
            @else
                <div class="alert alert-{{ $payment->status === 'verified' ? 'success' : 'danger' }}">
                    <span class="alert-icon">{{ $payment->status === 'verified' ? '✓' : '!' }}</span>
                    <div>
                        Pembayaran sudah {{ $payment->status === 'verified' ? 'diverifikasi' : 'ditolak' }}
                        @if ($payment->verified_at) pada {{ $payment->verified_at->format('d M Y, H:i') }} @endif.
                    </div>
                </div>
            @endif

            @if ($payment->order)
                <div class="card">
                    <div class="card-header"><h2>Ringkasan Pesanan</h2></div>
                    <div class="card-body">
                        <div class="price-line"><span>Total</span><span>{{ rupiah($payment->order->total_amount) }}</span></div>
                        <div class="price-line"><span>Sudah dibayar</span><span>{{ rupiah($payment->order->amount_paid) }}</span></div>
                        <div class="price-line"><span>Sisa</span><strong style="color:var(--danger)">{{ rupiah($payment->order->remainingAmount()) }}</strong></div>
                        <a href="{{ route('admin.orders.show', $payment->order) }}" class="btn btn-outline btn-sm btn-block mt-2">Buka Pesanan</a>
                    </div>
                </div>

                @if ($payment->order->items->isNotEmpty())
                    <div class="card">
                        <div class="card-header"><h2>Item</h2></div>
                        <div class="card-body">
                            <div class="stack">
                                @foreach ($payment->order->items as $item)
                                    <div class="flex-between text-sm">
                                        <span>{{ $item->product_name }} <span class="text-muted">×{{ $item->quantity }}</span></span>
                                        <span>{{ rupiah($item->line_total) }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </div>
@endsection
