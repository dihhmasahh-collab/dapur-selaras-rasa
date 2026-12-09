@extends('layouts.print')

@section('title', 'Invoice ' . $order->order_number)

@section('content')
    <div class="invoice">
        <div class="invoice-head">
            <div>
                <div class="brand">
                    <span class="brand-mark">DS</span>
                    <span class="brand-text">
                        <strong>{{ setting('store_name', 'Dapur Selaras Rasa') }}</strong>
                        <span>{{ setting('brand_tagline', config('shop.brand.tagline')) }}</span>
                    </span>
                </div>
                <div class="text-sm text-muted" style="margin-top:.6rem">
                    @if (setting('business_address'))<div>{{ setting('business_address') }}</div>@endif
                    @if (setting('whatsapp_number'))<div>WhatsApp: {{ setting('whatsapp_number') }}</div>@endif
                    @if (setting('contact_email'))<div>{{ setting('contact_email') }}</div>@endif
                </div>
            </div>
            <div class="invoice-meta">
                <div style="font-size:1.3rem;font-weight:800;color:var(--brand-700)">INVOICE</div>
                <div class="mono">{{ $order->order_number }}</div>
                <div>{{ $order->created_at?->format('d M Y') }}</div>
                <div style="margin-top:.4rem"><x-status-badge :status="$order->status" /></div>
            </div>
        </div>

        <div class="grid grid-2" style="gap:1.5rem;margin-bottom:1.5rem">
            <div>
                <div class="text-xs text-muted" style="text-transform:uppercase;letter-spacing:.08em;font-weight:700;margin-bottom:.3rem">Ditagihkan kepada</div>
                <strong>{{ $order->customer?->user?->name ?? $order->recipient_name }}</strong>
                <div class="text-sm text-muted">{{ $order->customer?->user?->email }}</div>
                <div class="text-sm text-muted">{{ $order->recipient_phone }}</div>
                <div class="text-sm text-muted">{{ $order->delivery_address ?: 'Ambil sendiri' }}</div>
            </div>
            <div style="text-align:right">
                <div class="text-xs text-muted" style="text-transform:uppercase;letter-spacing:.08em;font-weight:700;margin-bottom:.3rem">Detail Acara</div>
                <div class="text-sm">Tanggal: <strong>{{ $order->event_date?->format('d M Y') ?? '-' }}</strong></div>
                <div class="text-sm">Pengiriman: {{ delivery_method_label($order->delivery_method) }}</div>
                <div class="text-sm">Pembayaran: {{ payment_method_label($order->payment_method) }}</div>
                <div class="text-sm">Skema: {{ payment_scheme_label($order->payment_scheme) }}</div>
            </div>
        </div>

        <div class="table-wrap">
            <table class="table" style="min-width:0">
                <thead>
                    <tr>
                        <th>Deskripsi</th>
                        <th class="center">Qty</th>
                        <th class="right">Harga</th>
                        <th class="right">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($order->items as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->product_name }}</strong>
                                @if ($item->variant_name)<div class="text-xs text-muted">{{ $item->variant_name }}</div>@endif
                            </td>
                            <td class="center">{{ $item->quantity }}</td>
                            <td class="right">{{ rupiah($item->unit_price) }}</td>
                            <td class="right">{{ rupiah($item->line_total) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-muted">Custom order{{ $order->customOrder ? ' — ' . $order->customOrder->event_type : '' }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="invoice-totals" style="margin-top:1.25rem">
            <div class="price-line"><span>Subtotal</span><span>{{ rupiah($order->subtotal) }}</span></div>
            @if ((float) $order->discount_amount > 0)
                <div class="price-line"><span>Diskon</span><span>-{{ rupiah($order->discount_amount) }}</span></div>
            @endif
            <div class="price-line"><span>Ongkir</span><span>{{ rupiah($order->shipping_cost) }}</span></div>
            <div class="price-line total"><span>Total</span><span>{{ rupiah($order->total_amount) }}</span></div>
            <div class="price-line"><span>Sudah dibayar</span><span>{{ rupiah($order->amount_paid) }}</span></div>
            <div class="price-line"><span>Sisa tagihan</span><span>{{ rupiah($order->remainingAmount()) }}</span></div>
        </div>

        <div class="divider"></div>
        <p class="text-xs text-muted" style="text-align:center;margin:0">
            Terima kasih telah mempercayakan sajian acara Anda kepada {{ setting('store_name', 'Dapur Selaras Rasa') }}.
        </p>
    </div>
@endsection
