@extends('layouts.admin')

@section('title', 'Custom Order #' . $customOrder->id)
@section('breadcrumb', 'Penjualan / Custom Order')
@section('page_title', 'Detail Custom Order')

@section('content')
    <div class="page-head">
        <div>
            <div class="flex-center gap-sm flex-wrap">
                <h1 style="font-size:1.3rem">{{ $customOrder->event_type }}</h1>
                <x-custom-status-badge :status="$customOrder->status" />
            </div>
            <p>Diajukan {{ $customOrder->created_at?->format('d M Y, H:i') }}</p>
        </div>
        <a href="{{ route('admin.custom-orders.index') }}" class="btn btn-ghost btn-sm">Kembali</a>
    </div>

    <div class="grid" style="grid-template-columns:1.5fr .9fr;align-items:start;gap:1.25rem">
        <div class="stack">
            <div class="card">
                <div class="card-header"><h2>Kebutuhan Acara</h2></div>
                <div class="card-body">
                    <dl class="dl">
                        <dt>Pelanggan</dt>
                        <dd>
                            @if ($customOrder->customer)
                                <a href="{{ route('admin.customers.show', $customOrder->customer) }}">{{ $customOrder->customer->user?->name ?? 'Pelanggan' }}</a>
                            @else
                                -
                            @endif
                        </dd>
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
                    <div class="card-header"><h2>Lampiran Referensi</h2></div>
                    <div class="card-body">
                        <div class="grid grid-3">
                            @foreach ($customOrder->files as $file)
                                <a href="{{ route('files.custom-order', $file) }}" target="_blank" rel="noopener" class="card" style="overflow:hidden">
                                    @if (str_starts_with((string) $file->mime_type, 'image/'))
                                        <img src="{{ route('files.custom-order', $file) }}" alt="{{ $file->original_name }}" style="width:100%;aspect-ratio:1;object-fit:cover">
                                    @else
                                        <div style="aspect-ratio:1;display:grid;place-items:center;background:var(--surface-alt);font-size:1.6rem">📄</div>
                                    @endif
                                    <div class="text-xs truncate" style="padding:.4rem">{{ $file->original_name }}</div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            @if ($customOrder->offer_price !== null)
                <div class="card">
                    <div class="card-header"><h2>Penawaran</h2></div>
                    <div class="card-body">
                        <div class="flex-between gap">
                            <span class="text-sm text-muted">Harga penawaran</span>
                            <strong style="font-size:1.3rem;color:var(--brand-700)">{{ rupiah($customOrder->offer_price) }}</strong>
                        </div>
                        @if ($customOrder->offer_note)
                            <div class="notice text-sm mt-2">{{ $customOrder->offer_note }}</div>
                        @endif
                        <dl class="dl text-sm mt-2">
                            <dt>Dikirim</dt><dd>{{ $customOrder->offered_at?->format('d M Y, H:i') ?? '-' }}</dd>
                            <dt>Respons</dt><dd>{{ $customOrder->responded_at?->format('d M Y, H:i') ?? 'Belum direspons' }}</dd>
                        </dl>
                    </div>
                </div>
            @endif

            @if ($customOrder->order)
                <div class="card card-pad">
                    <div class="flex-between gap-sm flex-wrap">
                        <div>
                            <h3 style="font-size:1rem;margin:0">Pesanan Terkait</h3>
                            <p class="text-sm text-muted" style="margin:.2rem 0 0">Custom order ini sudah dikonversi menjadi pesanan.</p>
                        </div>
                        <a href="{{ route('admin.orders.show', $customOrder->order) }}" class="btn btn-primary btn-sm">
                            {{ $customOrder->order->order_number }}
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <div class="stack">
            <div class="card">
                <div class="card-header"><h2>Status</h2></div>
                <div class="card-body">
                    <div class="flex-center gap-sm mb-2">
                        <x-custom-status-badge :status="$customOrder->status" />
                    </div>
                    <dl class="dl text-sm">
                        <dt>Diajukan</dt><dd>{{ $customOrder->created_at?->format('d M Y') }}</dd>
                        <dt>Penawaran</dt><dd>{{ $customOrder->offered_at?->format('d M Y') ?? '-' }}</dd>
                        <dt>Respons</dt><dd>{{ $customOrder->responded_at?->format('d M Y') ?? '-' }}</dd>
                    </dl>
                </div>
            </div>

            @if ($customOrder->status === \App\Models\CustomOrder::WAITING)
                <div class="card" style="border-color:var(--brand)">
                    <div class="card-header"><h2>Kirim Penawaran</h2></div>
                    <div class="card-body">
                        <p class="text-sm text-muted">Pelanggan akan menerima notifikasi dan dapat menyetujui atau menolak penawaran.</p>
                        <form method="POST" action="{{ route('admin.custom-orders.offer', $customOrder) }}" data-confirm="Kirim penawaran ini ke pelanggan?" novalidate>
                            @csrf
                            <div class="form-group">
                                <label for="offer_price">Harga penawaran <span class="req">*</span></label>
                                <input id="offer_price" type="number" step="0.01" name="offer_price" value="{{ old('offer_price') }}"
                                       class="input @error('offer_price') is-invalid @enderror" required min="1" max="999999999" placeholder="0">
                                @error('offer_price')<div class="error-text">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="offer_note">Catatan penawaran</label>
                                <textarea id="offer_note" name="offer_note" class="textarea @error('offer_note') is-invalid @enderror" rows="3" maxlength="2000"
                                          placeholder="Rincian menu, dekorasi, atau ketentuan lain">{{ old('offer_note') }}</textarea>
                                @error('offer_note')<div class="error-text">{{ $message }}</div>@enderror
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Kirim Penawaran</button>
                        </form>
                    </div>
                </div>
            @elseif ($customOrder->status === \App\Models\CustomOrder::OFFERED)
                <div class="alert alert-info">
                    <span class="alert-icon">i</span>
                    <div>Penawaran sudah dikirim. Menunggu respons pelanggan sebelum dapat dikonversi menjadi pesanan.</div>
                </div>
            @endif

            @if ($customOrder->customer)
                <div class="card">
                    <div class="card-header"><h2>Pelanggan</h2></div>
                    <div class="card-body">
                        <div class="sidebar-user" style="padding:0">
                            <span class="avatar">{{ initials($customOrder->customer->user?->name) }}</span>
                            <div class="meta">
                                <strong style="color:var(--ink)">{{ $customOrder->customer->user?->name ?? 'Pelanggan' }}</strong>
                                <span style="color:var(--muted)">{{ $customOrder->customer->user?->email }}</span>
                            </div>
                        </div>
                        <a href="{{ route('admin.customers.show', $customOrder->customer) }}" class="btn btn-outline btn-sm btn-block mt-2">Buka Profil Pelanggan</a>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
