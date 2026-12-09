@extends('layouts.admin')

@section('title', 'Ulasan')
@section('breadcrumb', 'Penjualan')
@section('page_title', 'Ulasan Pesanan')

@section('content')
    <div class="page-head">
        <div>
            <p style="margin:0">Ulasan pelanggan atas pesanan yang sudah selesai. Publikasikan untuk ditampilkan di halaman produk terkait.</p>
        </div>
    </div>

    @if ($reviews->isEmpty())
        <x-empty-state title="Belum ada ulasan" text="Ulasan dari pelanggan akan tampil di sini." icon="★" />
    @else
        <div class="stack">
            @foreach ($reviews as $review)
                <div class="card">
                    <div class="card-body">
                        <div class="flex-between gap-sm flex-wrap mb-1">
                            <div>
                                <x-stars :rating="$review->rating" />
                                <div class="text-xs text-muted">
                                    {{ $review->order?->customer?->user?->name ?? $review->order?->recipient_name ?? 'Pelanggan' }}
                                    @if ($review->order)
                                        • <a href="{{ route('admin.orders.show', $review->order) }}" class="mono">{{ $review->order->order_number }}</a>
                                    @endif
                                </div>
                            </div>
                            <div class="flex-center gap-sm">
                                <span class="badge {{ $review->is_published ? 'badge-success' : 'badge-neutral' }}">
                                    {{ $review->is_published ? 'Terbit' : 'Belum terbit' }}
                                </span>
                                <span class="text-xs text-muted">{{ $review->created_at?->format('d M Y') }}</span>
                            </div>
                        </div>

                        @if ($review->comment)
                            <p class="text-sm" style="margin:.4rem 0 0;white-space:pre-line">{{ $review->comment }}</p>
                        @endif

                        @if ($review->order?->items->isNotEmpty())
                            <div class="text-xs text-muted mt-1">
                                Item: {{ $review->order->items->pluck('product_name')->take(5)->implode(', ') }}{{ $review->order->items->count() > 5 ? ', …' : '' }}
                            </div>
                        @endif
                    </div>
                    <div class="card-footer flex-between gap-sm flex-wrap">
                        <form method="POST" action="{{ route('admin.reviews.toggle', $review) }}">
                            @csrf
                            <button type="submit" class="btn btn-outline btn-xs">
                                {{ $review->is_published ? 'Sembunyikan' : 'Publikasikan' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" data-confirm="Hapus ulasan ini?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-ghost btn-xs" style="color:var(--danger)">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
        {{ $reviews->links('partials.pagination') }}
    @endif
@endsection
