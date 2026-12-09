@extends('layouts.admin')

@section('title', 'Pesanan ' . $order->order_number)
@section('breadcrumb', 'Penjualan / Pesanan')
@section('page_title', 'Detail Pesanan')

@section('content')
    @php
        $statusOrder = config('shop.order_status_order', []);
        $currentIndex = array_search($order->status, $statusOrder, true);
        $stageLabels = ['full' => 'Pembayaran Penuh', 'dp' => 'DP', 'settlement' => 'Pelunasan'];
        $paymentStatusTones = ['pending' => 'warning', 'verified' => 'success', 'rejected' => 'danger'];
        $paymentStatusLabels = ['pending' => 'Menunggu Verifikasi', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak'];
        $canCancel = in_array($order->status, config('shop.cancellable_by_admin', []), true);
        $canSettleCod = $order->isCod() && ! $order->isCancelled() && $order->remainingAmount() > 0;
    @endphp

    <div class="page-head">
        <div>
            <div class="flex-center gap-sm flex-wrap">
                <h1 class="mono" style="font-size:1.3rem">{{ $order->order_number }}</h1>
                <x-status-badge :status="$order->status" />
                @if ($order->customOrder)
                    <span class="badge badge-brand">Dari custom order</span>
                @endif
            </div>
            <p>Dibuat {{ $order->created_at?->format('d M Y, H:i') }} • {{ payment_method_label($order->payment_method) }}</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('admin.orders.index') }}" class="btn btn-ghost btn-sm">Kembali</a>
        </div>
    </div>

    @if (! $order->isCancelled() && $currentIndex !== false)
        <div class="card card-pad mb-3">
            <div class="flex-center gap-sm flex-wrap" style="font-size:.78rem;color:var(--muted)">
                @foreach ($statusOrder as $i => $status)
                    <span class="badge {{ $i <= $currentIndex ? 'badge-brand' : 'badge-neutral' }}">{{ status_label($status) }}</span>
                    @if (! $loop->last)<span>→</span>@endif
                @endforeach
            </div>
        </div>
    @endif

    @if ($order->isCancelled())
        <div class="alert alert-danger mb-3">
            <span class="alert-icon">!</span>
            <div>
                <strong>Pesanan dibatalkan.</strong>
                @if ($order->cancellation_reason)<div>{{ $order->cancellation_reason }}</div>@endif
                @if ($order->cancelled_at)<div class="text-xs">{{ $order->cancelled_at->format('d M Y, H:i') }}</div>@endif
            </div>
        </div>
    @endif

    <div class="grid" style="grid-template-columns:1.6fr .9fr;align-items:start;gap:1.25rem">
        <div class="stack">
            <div class="card">
                <div class="card-header"><h2>Item Pesanan</h2></div>
                @if ($order->items->isEmpty())
                    <div class="card-body text-sm text-muted">
                        Pesanan ini berasal dari custom order
                        @if ($order->customOrder)
                            — {{ $order->customOrder->event_type }} ({{ $order->customOrder->quantity }} unit).
                            <a href="{{ route('admin.custom-orders.show', $order->customOrder) }}">Lihat custom order</a>.
                        @else
                            .
                        @endif
                    </div>
                @else
                    <div class="table-wrap" style="border:0">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Kategori</th>
                                    <th class="center">Qty</th>
                                    <th class="right">Harga</th>
                                    <th class="right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->items as $item)
                                    <tr>
                                        <td>
                                            <strong>{{ $item->product_name }}</strong>
                                            @if ($item->variant_name)<div class="text-xs text-muted">{{ $item->variant_name }}</div>@endif
                                        </td>
                                        <td class="text-sm">{{ $item->category?->name ?? '-' }}</td>
                                        <td class="center">{{ $item->quantity }}</td>
                                        <td class="right">{{ rupiah($item->unit_price) }}</td>
                                        <td class="right font-semibold">{{ rupiah($item->line_total) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div class="card">
                <div class="card-header">
                    <h2>Pembayaran</h2>
                    @if ($canSettleCod)
                        <span class="badge badge-info">COD</span>
                    @endif
                </div>
                <div class="card-body">
                    @if ($order->payments->isEmpty())
                        <p class="text-muted text-sm">Belum ada pembayaran.</p>
                    @else
                        <div class="stack">
                            @foreach ($order->payments as $payment)
                                <div class="flex-between gap" style="border-bottom:1px solid var(--line);padding-bottom:.7rem">
                                    <div class="text-sm">
                                        <strong>{{ $stageLabels[$payment->stage] ?? $payment->stage }}</strong>
                                        <div class="text-xs text-muted">
                                            {{ $payment->paid_at?->format('d M Y, H:i') ?? $payment->created_at?->format('d M Y, H:i') }}
                                            @if ($payment->verifiedBy) • oleh {{ $payment->verifiedBy->name }} @endif
                                        </div>
                                        @if ($payment->rejection_reason)
                                            <div class="text-xs" style="color:var(--danger)">Ditolak: {{ $payment->rejection_reason }}</div>
                                        @endif
                                    </div>
                                    <div style="text-align:right">
                                        <div class="font-semibold">{{ rupiah($payment->amount) }}</div>
                                        <span class="badge badge-{{ $paymentStatusTones[$payment->status] ?? 'neutral' }}">
                                            {{ $paymentStatusLabels[$payment->status] ?? $payment->status }}
                                        </span>
                                        <div class="mt-1">
                                            @if ($payment->proof_path)
                                                <a href="{{ route('files.payment', $payment) }}" target="_blank" rel="noopener" class="btn btn-ghost btn-xs">Lihat bukti</a>
                                            @endif
                                            <a href="{{ route('admin.payments.show', $payment) }}" class="btn btn-outline btn-xs">Kelola</a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if ($canSettleCod)
                        <form method="POST" action="{{ route('admin.orders.cod', $order) }}" class="mt-3" novalidate>
                            @csrf
                            <h3 style="font-size:.95rem">Catat Pelunasan COD</h3>
                            <p class="text-xs text-muted">Sisa tagihan {{ rupiah($order->remainingAmount()) }} akan dicatat sebagai lunas.</p>
                            <div class="form-group">
                                <input type="text" name="note" class="input" maxlength="500" placeholder="Catatan (opsional)">
                            </div>
                            <button type="submit" class="btn btn-success btn-sm" data-confirm="Catat pelunasan COD sebesar {{ rupiah($order->remainingAmount()) }}?">Catat Pelunasan</button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2>Riwayat Status</h2></div>
                <div class="card-body">
                    @if ($order->statusHistory->isEmpty())
                        <p class="text-muted text-sm mb-0">Belum ada riwayat status.</p>
                    @else
                        <ul class="timeline">
                            @foreach ($order->statusHistory->sortByDesc('created_at') as $history)
                                <li>
                                    <div class="t-time">{{ $history->created_at?->format('d M Y, H:i') }}</div>
                                    <div class="t-title">
                                        @if ($history->from_status && $history->from_status !== $history->to_status)
                                            {{ status_label($history->from_status) }} → {{ status_label($history->to_status) }}
                                        @else
                                            {{ status_label($history->to_status) }}
                                        @endif
                                    </div>
                                    @if ($history->note)<div class="text-sm text-muted">{{ $history->note }}</div>@endif
                                    @if ($history->changedBy)<div class="text-xs text-muted">oleh {{ $history->changedBy->name }}</div>@endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>

        <div class="stack">
            <div class="card">
                <div class="card-header"><h2>Ubah Status</h2></div>
                <div class="card-body">
                    @if ($order->isCancelled())
                        <p class="text-muted text-sm mb-0">Pesanan sudah dibatalkan dan tidak dapat diubah.</p>
                    @elseif (empty($nextStatuses))
                        <p class="text-muted text-sm mb-0">Tidak ada transisi status yang tersedia saat ini.</p>
                    @else
                        <form method="POST" action="{{ route('admin.orders.status', $order) }}" novalidate>
                            @csrf
                            @method('PATCH')
                            <div class="form-group">
                                <label for="status">Status berikutnya</label>
                                <select id="status" name="status" class="select" required>
                                    @foreach ($nextStatuses as $status)
                                        <option value="{{ $status }}">{{ status_label($status) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="status-note">Catatan (opsional)</label>
                                <input id="status-note" type="text" name="note" class="input" maxlength="500">
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm btn-block">Perbarui Status</button>
                        </form>
                    @endif

                    @if ($canCancel)
                        <hr>
                        <form method="POST" action="{{ route('admin.orders.cancel', $order) }}" data-confirm="Batalkan pesanan ini?">
                            @csrf
                            <div class="form-group">
                                <label for="cancel-reason">Alasan pembatalan <span class="req">*</span></label>
                                <textarea id="cancel-reason" name="reason" class="textarea" rows="2" required minlength="5" maxlength="500"></textarea>
                            </div>
                            <button type="submit" class="btn btn-danger btn-sm btn-block">Batalkan Pesanan</button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2>Rincian Biaya</h2></div>
                <div class="card-body">
                    <div class="price-line"><span>Subtotal</span><span>{{ rupiah($order->subtotal) }}</span></div>
                    @if ((float) $order->discount_amount > 0)
                        <div class="price-line"><span>Diskon{{ $order->voucher ? ' (' . $order->voucher->code . ')' : '' }}</span><span style="color:var(--success)">-{{ rupiah($order->discount_amount) }}</span></div>
                    @endif
                    <div class="price-line"><span>Ongkir</span><span>{{ rupiah($order->shipping_cost) }}</span></div>
                    <div class="price-line total"><span>Total</span><span>{{ rupiah($order->total_amount) }}</span></div>
                    <div class="price-line"><span>Sudah dibayar</span><span>{{ rupiah($order->amount_paid) }}</span></div>
                    <div class="price-line"><span>Sisa</span><strong style="color:var(--danger)">{{ rupiah($order->remainingAmount()) }}</strong></div>
                    <div class="text-xs text-muted" style="margin-top:.5rem">
                        Skema: {{ payment_scheme_label($order->payment_scheme) }}
                        @if ($order->payment_scheme === 'dp') (DP {{ rtrim(rtrim(number_format((float) $order->dp_percentage, 2, ',', '.'), '0'), ',') }}%) @endif
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2>Pelanggan & Acara</h2></div>
                <div class="card-body">
                    <dl class="dl">
                        <dt>Pelanggan</dt>
                        <dd>
                            @if ($order->customer)
                                <a href="{{ route('admin.customers.show', $order->customer) }}">{{ $order->customer->user?->name ?? 'Pelanggan' }}</a>
                            @else
                                {{ $order->recipient_name }}
                            @endif
                        </dd>
                        <dt>Telepon</dt><dd>{{ $order->recipient_phone }}</dd>
                        <dt>Tanggal acara</dt><dd>{{ $order->event_date?->format('d M Y') ?? '-' }}</dd>
                        <dt>Pengiriman</dt><dd>{{ delivery_method_label($order->delivery_method) }}</dd>
                        <dt>Area</dt><dd>{{ $order->deliveryArea?->name ?? '-' }}</dd>
                        <dt>Alamat</dt><dd>{{ $order->delivery_address ?: ($order->delivery_method === 'pickup' ? 'Ambil sendiri' : '-') }}</dd>
                        <dt>Penerima</dt><dd>{{ $order->recipient_name }}</dd>
                    </dl>
                    @if ($order->notes)
                        <hr>
                        <div class="text-sm"><span class="text-muted">Catatan:</span> {{ $order->notes }}</div>
                    @endif
                </div>
            </div>

            @if ($order->review)
                <div class="card">
                    <div class="card-header"><h2>Ulasan Pelanggan</h2></div>
                    <div class="card-body">
                        <x-stars :rating="$order->review->rating" />
                        @if ($order->review->comment)<p class="text-sm mt-1">{{ $order->review->comment }}</p>@endif
                        <span class="badge {{ $order->review->is_published ? 'badge-success' : 'badge-neutral' }}">
                            {{ $order->review->is_published ? 'Dipublikasikan' : 'Belum dipublikasikan' }}
                        </span>
                        <a href="{{ route('admin.reviews.index') }}" class="btn btn-ghost btn-xs">Kelola ulasan</a>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
