@extends('layouts.customer')

@section('title', 'Keranjang Belanja')
@section('breadcrumb', 'Belanja')
@section('page_title', 'Keranjang Belanja')

@section('content')
    @if ($items->isEmpty())
        <x-empty-state title="Keranjang masih kosong" text="Yuk pilih menu untuk acara Anda." icon="🛒">
            <a href="{{ route('products.index') }}" class="btn btn-primary">Lihat Menu</a>
        </x-empty-state>
    @else
        <div class="grid" style="grid-template-columns:1.6fr .8fr;align-items:start;gap:1.25rem">
            <div class="card">
                <div class="card-header">
                    <h2>Item ({{ $items->count() }})</h2>
                    <a href="{{ route('products.index') }}" class="btn btn-ghost btn-sm">+ Tambah item</a>
                </div>
                <div class="card-body" style="padding:0">
                    @foreach ($items as $item)
                        @php
                            $product = $item->variant->product;
                            $unitPrice = (float) $product->price_base + (float) $item->variant->price_adjustment;
                            $lineTotal = $unitPrice * $item->quantity;
                            $image = $product->imageUrl();
                            $unit = $product->category?->capacity_unit ?? 'pcs';
                            $minOrder = max(1, (int) $product->min_order);
                        @endphp
                        <div class="notif" style="align-items:center;padding:1rem">
                            <div style="width:74px;height:74px;border-radius:10px;overflow:hidden;background:var(--surface-alt);flex:none">
                                @if ($image)
                                    <img src="{{ $image }}" alt="{{ $product->name }}" style="width:100%;height:100%;object-fit:cover">
                                @else
                                    <div style="width:100%;height:100%;display:grid;place-items:center;color:var(--brand)">🍽️</div>
                                @endif
                            </div>
                            <div style="flex:1;min-width:0">
                                <strong>{{ $product->name }}</strong>
                                <div class="text-xs text-muted">{{ $item->variant->name }} • {{ rupiah($unitPrice) }} / {{ $unit }}</div>
                                <div class="text-xs text-muted">Min. {{ $minOrder }} {{ $unit }}</div>
                            </div>
                            <div style="text-align:right">
                                <div class="font-semibold">{{ rupiah($lineTotal) }}</div>
                                <div class="flex-center gap-sm" style="justify-content:flex-end;margin-top:.4rem">
                                    <form method="POST" action="{{ route('customer.cart.update', $item->id) }}" class="flex-center gap-sm">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="{{ $minOrder }}" max="999" class="input" style="width:80px;padding:.3rem .4rem;text-align:center">
                                        <button type="submit" class="btn btn-outline btn-xs">Ubah</button>
                                    </form>
                                    <form method="POST" action="{{ route('customer.cart.remove', $item->id) }}" data-confirm="Hapus item ini dari keranjang?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-ghost btn-xs" style="color:var(--danger)">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card sticky-col">
                <div class="card-header"><h2>Ringkasan</h2></div>
                <div class="card-body">
                    <div class="price-line"><span>Subtotal</span><strong>{{ rupiah($subtotal) }}</strong></div>
                    <div class="price-line"><span>Ongkir</span><span class="text-muted text-sm">Dihitung saat checkout</span></div>
                    <div class="price-line total"><span>Perkiraan total</span><span>{{ rupiah($subtotal) }}</span></div>
                    <p class="text-xs text-muted" style="margin:.5rem 0 1rem">Total final dihitung berdasarkan area pengiriman dan voucher.</p>
                    <a href="{{ route('customer.checkout') }}" class="btn btn-primary btn-lg btn-block">Lanjut ke Checkout</a>
                    <a href="{{ route('products.index') }}" class="btn btn-ghost btn-block mt-1">Belanja Lagi</a>
                </div>
            </div>
        </div>
    @endif
@endsection
