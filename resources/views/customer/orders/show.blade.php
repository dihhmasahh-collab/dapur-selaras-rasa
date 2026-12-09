@extends('layouts.customer')

@section('title', 'Detail Pesanan ' . $order->order_number)
@section('breadcrumb', 'Transaksi')
@section('page_title', 'Detail Pesanan')

@section('content')
    @php
        $stageLabels = ['full' => 'Pembayaran Penuh', 'dp' => 'DP', 'settlement' => 'Pelunasan'];
        $paymentStatusLabels = ['pending' => 'Menunggu Verifikasi', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak'];
        $paymentStatusTones = ['pending' => 'warning', 'verified' => 'success', 'rejected' => 'danger'];
        $statusOrder = config('shop.order_status_order', []);
        $currentIndex = array_search($order->status, $statusOrder, true);
    @endphp

    <div class="page-head">
        <div>
            <div class="flex-center gap-sm">
                <h1 class="mono" style="font-size:1.3rem">{{ $order->order_number }}</h1>
                <x-status-badge :status="$order->status" />
            </div>
            <p>Dibuat {{ $order->created_at?->format('d M Y, H:i') }}</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('customer.orders.invoice', $order) }}" class="btn btn-outline btn-sm" target="_blank">Invoice</a>
            <a href="{{ route('customer.orders.index') }}" class="btn btn-ghost btn-sm">Kembali</a>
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

    <div class="grid" style="grid-template-columns:1.5fr .85fr;align-items:start;gap:1.25rem">
        <div class="stack">
            <div class="card">
                <div class="card-header"><h2>Item Pesanan</h2></div>
                @if ($order->items->isEmpty())
                    <div class="card-body text-muted text-sm">
                        Pesanan ini berasal dari custom order.
                        @if ($order->customOrder)
                            <a href="{{ route('customer.custom-orders.show', $order->customOrder) }}">Lihat detail custom order</a>.
                        @endif
                    </div>
                @else
                    <div class="table-wrap" style="border:0">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Produk</th>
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
                <div class="card-header"><h2>Pembayaran</h2></div>
                <div class="card-body">
                    @if ($order->payments->isEmpty())
                        <p class="text-muted text-sm">Belum ada pembayaran yang dikirim.</p>
                    @else
                        <div class="stack">
                            @foreach ($order->payments as $payment)
                                <div class="flex-between gap" style="border-bottom:1px solid var(--line);padding-bottom:.6rem">
                                    <div class="text-sm">
                                        <strong>{{ $stageLabels[$payment->stage] ?? $payment->stage }}</strong>
                                        <div class="text-xs text-muted">{{ $payment->paid_at?->format('d M Y, H:i') ?? $payment->created_at?->format('d M Y, H:i') }}</div>
                                        @if ($payment->rejection_reason)
                                            <div class="text-xs" style="color:var(--danger)">Alasan: {{ $payment->rejection_reason }}</div>
                                        @endif
                                    </div>
                                    <div style="text-align:right">
                                        <div class="font-semibold">{{ rupiah($payment->amount) }}</div>
                                        <span class="badge badge-{{ $paymentStatusTones[$payment->status] ?? 'neutral' }}">{{ $paymentStatusLabels[$payment->status] ?? $payment->status }}</span>
                                        @if ($payment->proof_path)
                                            <div><a href="{{ route('files.payment', $payment) }}" target="_blank" class="text-xs">Lihat bukti</a></div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if (! $order->isCod() && ! $order->isFullyPaid() && ! $order->isCancelled())
                        @can('pay', $order)
                            <a href="{{ route('customer.payments.show', $order) }}" class="btn btn-primary btn-sm mt-2">Kirim Bukti Pembayaran</a>
                        @endcan
                    @elseif ($order->isCod())
                        <div class="alert alert-info mt-2"><span class="alert-icon">i</span><div>Pesanan COD dibayar saat pengiriman/pengambilan.</div></div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2>Riwayat Status</h2></div>
                <div class="card-body">
                    @if ($order->statusHistory->isEmpty())
                        <p class="text-muted text-sm mb-0">Belum ada riwayat.</p>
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

        <div class="stack sticky-col">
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
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2>Informasi Acara</h2></div>
                <div class="card-body">
                    <dl class="dl">
                        <dt>Tanggal</dt><dd>{{ $order->event_date?->format('d M Y') ?? '-' }}</dd>
                        <dt>Metode</dt><dd>{{ delivery_method_label($order->delivery_method) }}</dd>
                        <dt>Area</dt><dd>{{ $order->deliveryArea?->name ?? '-' }}</dd>
                        <dt>Penerima</dt><dd>{{ $order->recipient_name }}</dd>
                        <dt>Telepon</dt><dd>{{ $order->recipient_phone }}</dd>
                        <dt>Alamat</dt><dd>{{ $order->delivery_address ?: ($order->delivery_method === 'pickup' ? 'Ambil sendiri' : '-') }}</dd>
                        <dt>Pembayaran</dt><dd>{{ payment_method_label($order->payment_method) }}</dd>
                        <dt>Skema</dt><dd>{{ payment_scheme_label($order->payment_scheme) }}</dd>
                    </dl>
                    @if ($order->notes)
                        <hr>
                        <div class="text-sm"><span class="text-muted">Catatan:</span> {{ $order->notes }}</div>
                    @endif
                </div>
            </div>

            @if ($order->customOrder)
                <div class="card card-pad">
                    <h3 style="font-size:1rem">Custom Order</h3>
                    <p class="text-sm text-muted">Pesanan ini dikonversi dari custom order.</p>
                    <a href="{{ route('customer.custom-orders.show', $order->customOrder) }}" class="btn btn-outline btn-sm">Lihat Custom Order</a>
                </div>
            @endif

            @can('cancel', $order)
                <div class="card card-pad">
                    <h3 style="font-size:1rem">Batalkan Pesanan</h3>
                    <p class="text-sm text-muted">Pembatalan tidak dapat dibatalkan kembali.</p>
                    <form method="POST" action="{{ route('customer.orders.cancel', $order) }}" data-confirm="Yakin membatalkan pesanan ini?">
                        @csrf
                        <div class="form-group" style="margin-bottom:.6rem">
                            <textarea name="reason" class="textarea" rows="2" required minlength="5" maxlength="500" placeholder="Alasan pembatalan..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger btn-sm btn-block">Batalkan Pesanan</button>
                    </form>
                </div>
            @endcan

            @can('review', $order)
                <div class="card card-pad">
                    <h3 style="font-size:1rem">Beri Ulasan</h3>
                    <p class="text-sm text-muted">Bagikan pengalaman Anda untuk pesanan ini.</p>
                    <form method="POST" action="{{ route('customer.orders.review', $order) }}">
                        @csrf
                        <div class="form-group">
                            <label>Rating</label>
                            <select name="rating" class="select" required>
                                <option value="5">★★★★★ (5)</option>
                                <option value="4">★★★★ (4)</option>
                                <option value="3">★★★ (3)</option>
                                <option value="2">★★ (2)</option>
                                <option value="1">★ (1)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <textarea name="comment" class="textarea" rows="3" maxlength="1000" placeholder="Komentar (opsional)"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm btn-block">Kirim Ulasan</button>
                    </form>
                </div>
            @endcan

            @if ($order->review)
                <div class="card card-pad">
                    <h3 style="font-size:1rem">Ulasan Anda</h3>
                    <x-stars :rating="$order->review->rating" />
                    @if ($order->review->comment)<p class="text-sm" style="margin:.5rem 0 0">{{ $order->review->comment }}</p>@endif
                </div>
            @endif
        </div>
    </div>
@endsection
