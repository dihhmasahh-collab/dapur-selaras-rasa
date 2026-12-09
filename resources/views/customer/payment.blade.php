@extends('layouts.customer')

@section('title', 'Pembayaran ' . $order->order_number)
@section('breadcrumb', 'Transaksi')
@section('page_title', 'Pembayaran')

@section('content')
    @php
        $stageLabels = ['full' => 'Pembayaran Penuh', 'dp' => 'DP', 'settlement' => 'Pelunasan'];
        $paymentStatusLabels = ['pending' => 'Menunggu Verifikasi', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak'];
        $paymentStatusTones = ['pending' => 'warning', 'verified' => 'success', 'rejected' => 'danger'];
    @endphp

    <div class="page-head">
        <div>
            <div class="flex-center gap-sm">
                <h1 class="mono" style="font-size:1.3rem">{{ $order->order_number }}</h1>
                <x-status-badge :status="$order->status" />
            </div>
            <p>Total tagihan {{ rupiah($order->total_amount) }} • Sisa {{ rupiah($order->remainingAmount()) }}</p>
        </div>
        <a href="{{ route('customer.orders.show', $order) }}" class="btn btn-ghost btn-sm">Kembali ke Pesanan</a>
    </div>

    @if ($pending)
        <div class="alert alert-info mb-3">
            <span class="alert-icon">i</span>
            <div>Bukti pembayaran Anda sedang menunggu verifikasi admin. Anda dapat mengirim bukti baru setelah proses ini selesai.</div>
        </div>
    @endif

    <div class="grid" style="grid-template-columns:1.3fr .9fr;align-items:start;gap:1.25rem">
        <div class="card">
            <div class="card-header"><h2>Kirim Bukti Pembayaran</h2></div>
            <div class="card-body">
                <div class="notice mb-3">
                    <div class="text-xs text-muted" style="text-transform:uppercase;letter-spacing:.08em;font-weight:700">Tahap pembayaran</div>
                    <div class="flex-between gap">
                        <strong style="font-size:1.1rem">{{ $stageLabels[$stage] ?? $stage }}</strong>
                        <span style="font-size:1.4rem;font-weight:800;color:var(--brand-700)">{{ rupiah($amount) }}</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('customer.payments.upload', $order) }}" enctype="multipart/form-data" novalidate>
                    @csrf
                    <div class="form-group">
                        <label for="proof">Bukti pembayaran <span class="req">*</span></label>
                        <input id="proof" type="file" name="proof" class="input @error('proof') is-invalid @enderror" accept=".jpg,.jpeg,.png,.webp,.pdf" required data-file-preview="#proof-preview">
                        @error('proof')<div class="error-text">{{ $message }}</div>@enderror
                        <div class="hint">JPG, PNG, WEBP, atau PDF. Maksimal 5 MB.</div>
                        <div id="proof-preview" style="margin-top:.6rem"></div>
                    </div>
                    <div class="form-group">
                        <label for="note">Catatan</label>
                        <textarea id="note" name="note" class="textarea" rows="2" maxlength="500" placeholder="Contoh: transfer dari rekening a.n. ...">{{ old('note') }}</textarea>
                    </div>
                    @cannot('pay', $order)
                        <div class="alert alert-warning"><span class="alert-icon">!</span><div>Pembayaran tidak dapat dikirim pada status pesanan ini.</div></div>
                    @endcannot
                    <button type="submit" class="btn btn-primary btn-lg btn-block" @cannot('pay', $order) disabled @endcannot>Kirim Bukti</button>
                </form>
            </div>
        </div>

        <div class="stack">
            <div class="card">
                <div class="card-header"><h2>Rekening Tujuan</h2></div>
                <div class="card-body">
                    @if ($banks->isEmpty())
                        <div class="alert alert-warning" style="margin:0"><span class="alert-icon">!</span><div>Belum ada rekening aktif. Silakan hubungi admin.</div></div>
                        <a href="{{ route('contact.index') }}" class="btn btn-outline btn-sm mt-2">Hubungi Kami</a>
                    @else
                        <div class="stack">
                            @foreach ($banks as $bank)
                                <div style="border:1px solid var(--line);border-radius:10px;padding:.8rem 1rem">
                                    <div class="flex-between">
                                        <strong>{{ $bank->bank_name }}</strong>
                                        <button type="button" class="btn btn-ghost btn-xs" data-copy="{{ $bank->account_number }}">Salin</button>
                                    </div>
                                    <div class="mono" style="font-size:1.15rem;margin:.2rem 0">{{ $bank->account_number }}</div>
                                    <span class="text-xs text-muted">a.n. {{ $bank->account_holder }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2>Riwayat Pembayaran</h2></div>
                <div class="card-body">
                    @if ($order->payments->isEmpty())
                        <p class="text-muted text-sm mb-0">Belum ada pembayaran.</p>
                    @else
                        <div class="stack">
                            @foreach ($order->payments as $payment)
                                <div class="flex-between gap" style="border-bottom:1px solid var(--line);padding-bottom:.6rem">
                                    <div class="text-sm">
                                        <strong>{{ $stageLabels[$payment->stage] ?? $payment->stage }}</strong>
                                        <div class="text-xs text-muted">{{ $payment->created_at?->format('d M Y') }}</div>
                                        @if ($payment->rejection_reason)
                                            <div class="text-xs" style="color:var(--danger)">{{ $payment->rejection_reason }}</div>
                                        @endif
                                    </div>
                                    <div style="text-align:right">
                                        <div class="font-semibold text-sm">{{ rupiah($payment->amount) }}</div>
                                        <span class="badge badge-{{ $paymentStatusTones[$payment->status] ?? 'neutral' }}">{{ $paymentStatusLabels[$payment->status] ?? $payment->status }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
