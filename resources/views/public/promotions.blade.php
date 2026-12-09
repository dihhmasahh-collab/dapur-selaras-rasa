@extends('layouts.public')

@section('title', 'Promo & Voucher — ' . setting('store_name', 'Dapur Selaras Rasa'))
@section('meta_description', 'Penawaran, promo, dan voucher aktif dari Dapur Selaras Rasa.')

@section('content')
    <section class="section-tight" style="background:#fff;border-bottom:1px solid var(--line)">
        <div class="container">
            <span class="eyebrow" style="text-transform:uppercase;letter-spacing:.12em;font-size:.74rem;font-weight:700;color:var(--accent-600)">Penawaran</span>
            <h1 style="margin:.2rem 0">Promo &amp; Voucher</h1>
            <p class="text-muted" style="margin:0">Hemat lebih banyak dengan penawaran yang sedang berlangsung.</p>
        </div>
    </section>

    <section class="section-tight">
        <div class="container">
            <div class="section-head">
                <div><h2 style="margin:0">Promo aktif</h2></div>
            </div>

            @if ($promotions->isEmpty())
                <x-empty-state title="Belum ada promo aktif" text="Nantikan penawaran menarik dari kami." icon="🎁" />
            @else
                <div class="grid grid-3">
                    @foreach ($promotions as $promotion)
                        <div class="card card-hover" style="display:flex;flex-direction:column">
                            @if ($promotion->banner)
                                <img src="{{ asset('storage/' . ltrim($promotion->banner->image_path, '/')) }}" alt="{{ $promotion->title }}" style="width:100%;aspect-ratio:16/9;object-fit:cover">
                            @else
                                <div style="aspect-ratio:16/9;background:linear-gradient(135deg,var(--brand-050),var(--accent-050));display:grid;place-items:center;font-size:2rem">🎉</div>
                            @endif
                            <div class="card-body" style="display:flex;flex-direction:column;gap:.4rem;flex:1">
                                <span class="badge badge-brand" style="align-self:flex-start">
                                    {{ ucfirst(str_replace('_', ' ', $promotion->type)) }}
                                </span>
                                <h3 style="margin:.2rem 0">{{ $promotion->title }}</h3>
                                <p class="text-muted text-sm" style="margin:0">
                                    @if ($promotion->discount_type === 'percent')
                                        Diskon {{ rtrim(rtrim(number_format((float) $promotion->discount_value, 2, ',', '.'), '0'), ',') }}%
                                    @else
                                        Potongan {{ rupiah($promotion->discount_value) }}
                                    @endif
                                </p>
                                @if ($promotion->ends_at)
                                    <p class="text-xs text-muted" style="margin:0">Berlaku hingga {{ $promotion->ends_at->format('d M Y') }}</p>
                                @endif
                                <div style="margin-top:auto;padding-top:.6rem">
                                    <a href="{{ route('products.index') }}" class="btn btn-outline btn-sm">Belanja sekarang</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                {{ $promotions->links() }}
            @endif
        </div>
    </section>

    <section class="section-tight" style="background:var(--brand-050)">
        <div class="container">
            <div class="section-head">
                <div>
                    <h2 style="margin:0">Voucher tersedia</h2>
                    <p>Gunakan kode voucher saat checkout untuk mendapatkan potongan harga.</p>
                </div>
            </div>

            @if ($vouchers->isEmpty())
                <x-empty-state title="Belum ada voucher" text="Voucher baru akan segera hadir." icon="🎟️" />
            @else
                <div class="grid grid-3">
                    @foreach ($vouchers as $voucher)
                        <div class="card card-pad" style="border-style:dashed;border-color:var(--brand)">
                            <div class="flex-between">
                                <span class="badge badge-brand">{{ $voucher->type === 'percent' ? 'Diskon %' : 'Potongan' }}</span>
                                @if ($voucher->quota !== null)
                                    <span class="text-xs text-muted">Sisa {{ $voucher->quotaRemaining() }}</span>
                                @endif
                            </div>
                            <div style="font-size:1.5rem;font-weight:800;color:var(--brand-700);margin:.5rem 0 .2rem">
                                @if ($voucher->type === 'percent')
                                    {{ rtrim(rtrim(number_format((float) $voucher->value, 2, ',', '.'), '0'), ',') }}%
                                @else
                                    {{ rupiah($voucher->value) }}
                                @endif
                            </div>
                            <p class="text-xs text-muted" style="margin:0">
                                Min. belanja {{ rupiah($voucher->min_purchase) }}
                                @if ($voucher->max_discount)
                                    • Maks. potongan {{ rupiah($voucher->max_discount) }}
                                @endif
                            </p>
                            @if ($voucher->expires_at)
                                <p class="text-xs text-muted" style="margin:.2rem 0 .6rem">Hingga {{ $voucher->expires_at->format('d M Y') }}</p>
                            @endif
                            <div class="input-group" style="margin-top:.6rem">
                                <input type="text" class="input mono" value="{{ $voucher->code }}" readonly aria-label="Kode voucher">
                                <button type="button" class="btn btn-primary" data-copy="{{ $voucher->code }}">Salin</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
