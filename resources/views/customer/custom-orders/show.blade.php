@extends('layouts.customer')

@section('title', 'Custom Order #' . $customOrder->id)
@section('breadcrumb', 'Layanan')
@section('page_title', 'Detail Custom Order')

@section('content')
    @php
        $canRespond = auth()->user()->can('respond', $customOrder);
        $canConvert = auth()->user()->can('convert', $customOrder);
        $canCancel = auth()->user()->can('cancel', $customOrder);
    @endphp

    <div class="page-head">
        <div>
            <div class="flex-center gap-sm">
                <h1 style="font-size:1.3rem">{{ $customOrder->event_type }}</h1>
                <x-custom-status-badge :status="$customOrder->status" />
            </div>
            <p>Diajukan {{ $customOrder->created_at?->format('d M Y, H:i') }}</p>
        </div>
        <a href="{{ route('customer.custom-orders.index') }}" class="btn btn-ghost btn-sm">Kembali</a>
    </div>

    <div class="grid" style="grid-template-columns:1.5fr .85fr;align-items:start;gap:1.25rem">
        <div class="stack">
            <div class="card">
                <div class="card-header"><h2>Kebutuhan Acara</h2></div>
                <div class="card-body">
                    <dl class="dl">
                        <dt>Jenis acara</dt><dd>{{ $customOrder->event_type }}</dd>
                        <dt>Jenis produk</dt><dd>{{ $customOrder->product_type }}</dd>
                        <dt>Jumlah</dt><dd>{{ $customOrder->quantity }} unit</dd>
                        <dt>Tanggal acara</dt><dd>{{ $customOrder->event_date?->format('d M Y') ?? 'Menyusul' }}</dd>
                        <dt>Anggaran</dt><dd>{{ $customOrder->budget ? rupiah($customOrder->budget) : 'Tidak ditentukan' }}</dd>
                        <dt>Tema</dt><dd>{{ $customOrder->theme ?: '-' }}</dd>
                    </dl>
                    <hr>
                    <div class="text-sm" style="white-space:pre-line">{{ $customOrder->description }}</div>
                </div>
            </div>

            @if ($customOrder->files->isNotEmpty())
                <div class="card">
                    <div class="card-header"><h2>Foto Referensi</h2></div>
                    <div class="card-body">
                        <div class="grid grid-3">
                            @foreach ($customOrder->files as $file)
                                <a href="{{ route('files.custom-order', $file) }}" target="_blank" class="card" style="overflow:hidden">
                                    @if (str_starts_with((string) $file->mime_type, 'image/'))
                                        <img src="{{ route('files.custom-order', $file) }}" alt="{{ $file->original_name }}" style="width:100%;aspect-ratio:1;object-fit:cover">
                                    @else
                                        <div style="aspect-ratio:1;display:grid;place-items:center;background:var(--surface-alt)">📎</div>
                                    @endif
                                    <div class="text-xs truncate" style="padding:.4rem">{{ $file->original_name }}</div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            @if ($customOrder->status === \App\Models\CustomOrder::OFFERED)
                <div class="card" style="border-color:var(--brand)">
                    <div class="card-header" style="background:var(--brand-050)"><h2>Penawaran dari Kami</h2></div>
                    <div class="card-body">
                        <div class="flex-between gap" style="margin-bottom:.6rem">
                            <span class="text-sm text-muted">Harga penawaran</span>
                            <strong style="font-size:1.4rem;color:var(--brand-700)">{{ rupiah($customOrder->offer_price) }}</strong>
                        </div>
                        @if ($customOrder->offer_note)
                            <div class="notice text-sm">{{ $customOrder->offer_note }}</div>
                        @endif
                        <form method="POST" action="{{ route('customer.custom-orders.respond', $customOrder) }}">
                            @csrf
                            <div class="form-group">
                                <label for="note">Catatan (opsional)</label>
                                <input id="note" type="text" name="note" class="input" maxlength="1000" placeholder="Tambahkan catatan pada respons">
                            </div>
                            <div class="grid grid-2">
                                <button type="submit" name="decision" value="accept" class="btn btn-success btn-block">Setujui Penawaran</button>
                                <button type="submit" name="decision" value="reject" class="btn btn-danger btn-block" data-confirm="Tolak penawaran ini?">Tolak</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

            @if ($customOrder->status === \App\Models\CustomOrder::ACCEPTED && $customOrder->order === null)
                <div class="card" style="border-color:var(--brand)">
                    <div class="card-header" style="background:var(--brand-050)"><h2>Lanjutkan ke Pesanan</h2></div>
                    <div class="card-body">
                        <p class="text-sm text-muted">Penawaran disetujui. Lengkapi detail pengiriman dan pembayaran untuk membuat pesanan.</p>
                        <form method="POST" action="{{ route('customer.custom-orders.convert', $customOrder) }}" novalidate>
                            @csrf
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Tanggal acara <span class="req">*</span></label>
                                    <input type="date" name="event_date" value="{{ old('event_date', $customOrder->event_date?->format('Y-m-d')) }}" class="input" min="{{ now()->format('Y-m-d') }}" required>
                                </div>
                                <div class="form-group">
                                    <label>Metode pengiriman <span class="req">*</span></label>
                                    <select name="delivery_method" class="select" required>
                                        <option value="delivery" @selected(old('delivery_method') === 'delivery')>Dikirim</option>
                                        <option value="pickup" @selected(old('delivery_method') === 'pickup')>Ambil sendiri</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Area pengiriman</label>
                                <select name="delivery_area_id" class="select">
                                    <option value="">Pilih area (jika dikirim)</option>
                                    @foreach ($areas as $area)
                                        <option value="{{ $area->id }}" @selected((string) old('delivery_area_id') === (string) $area->id)>{{ $area->name }} — {{ rupiah($area->shipping_cost) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Nama penerima <span class="req">*</span></label>
                                    <input type="text" name="recipient_name" value="{{ old('recipient_name', auth()->user()->name) }}" class="input" required maxlength="100">
                                </div>
                                <div class="form-group">
                                    <label>Telepon penerima <span class="req">*</span></label>
                                    <input type="text" name="recipient_phone" value="{{ old('recipient_phone', auth()->user()->phone) }}" class="input" required maxlength="20">
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Alamat pengiriman</label>
                                <textarea name="delivery_address" class="textarea" rows="2" maxlength="500">{{ old('delivery_address') }}</textarea>
                            </div>
                            <div class="form-group">
                                <label>Metode pembayaran <span class="req">*</span></label>
                                <select name="payment_method" class="select" required>
                                    <option value="bank_transfer" @selected(old('payment_method') === 'bank_transfer')>Transfer Bank</option>
                                    <option value="e_wallet" @selected(old('payment_method') === 'e_wallet')>E-Wallet</option>
                                    @if ($codEnabled)
                                        <option value="cod" @selected(old('payment_method') === 'cod')>COD (Bayar di Tempat)</option>
                                    @endif
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Buat Pesanan dari Penawaran</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>

        <div class="stack">
            <div class="card">
                <div class="card-header"><h2>Status</h2></div>
                <div class="card-body">
                    <div class="flex-center gap-sm" style="margin-bottom:.6rem">
                        <x-custom-status-badge :status="$customOrder->status" />
                    </div>
                    <dl class="dl text-sm">
                        <dt>Diajukan</dt><dd>{{ $customOrder->created_at?->format('d M Y') }}</dd>
                        @if ($customOrder->offered_at)<dt>Penawaran</dt><dd>{{ $customOrder->offered_at->format('d M Y') }}</dd>@endif
                        @if ($customOrder->responded_at)<dt>Respons</dt><dd>{{ $customOrder->responded_at->format('d M Y') }}</dd>@endif
                    </dl>
                    @if ($customOrder->offer_price && $customOrder->status !== \App\Models\CustomOrder::OFFERED)
                        <hr>
                        <div class="flex-between"><span class="text-sm text-muted">Harga penawaran</span><strong>{{ rupiah($customOrder->offer_price) }}</strong></div>
                    @endif
                </div>
            </div>

            @if ($customOrder->order)
                <div class="card card-pad">
                    <h3 style="font-size:1rem">Pesanan Terkait</h3>
                    <p class="text-sm text-muted">Custom order ini sudah dikonversi menjadi pesanan.</p>
                    <a href="{{ route('customer.orders.show', $customOrder->order) }}" class="btn btn-primary btn-sm">Lihat Pesanan</a>
                </div>
            @endif

            @if ($canCancel)
                <div class="card card-pad">
                    <h3 style="font-size:1rem">Batalkan Pengajuan</h3>
                    <form method="POST" action="{{ route('customer.custom-orders.cancel', $customOrder) }}" data-confirm="Batalkan custom order ini?">
                        @csrf
                        <div class="form-group" style="margin-bottom:.6rem">
                            <textarea name="reason" class="textarea" rows="2" required minlength="5" maxlength="500" placeholder="Alasan pembatalan..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger btn-sm btn-block">Batalkan</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
@endsection
