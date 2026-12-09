@props(['product'])
@php
    $image = $product->imageUrl();
    $price = $product->startingPrice();
    $minOrder = max(1, (int) ($product->min_order ?? 1));
    $unit = $product->category?->capacity_unit ?? 'pcs';
@endphp
<article class="product-card">
    <a href="{{ route('products.show', $product->slug) }}" class="product-media" aria-label="{{ $product->name }}">
        @if ($image)
            <img src="{{ $image }}" alt="{{ $product->name }}" loading="lazy">
        @else
            <div class="ph">{{ $product->category?->name ?? 'Menu' }}</div>
        @endif
        @if ($product->category)
            <span class="badge badge-brand product-cat">{{ $product->category->name }}</span>
        @endif
    </a>
    <div class="product-body">
        <h3><a href="{{ route('products.show', $product->slug) }}" style="color:var(--ink)">{{ $product->name }}</a></h3>
        <div class="product-meta">Min. {{ $minOrder }} {{ $unit }}</div>
        <div class="flex-between" style="margin-top:.5rem">
            <div>
                <div class="text-xs text-muted">Mulai dari</div>
                <div class="product-price">{{ rupiah($price) }}</div>
            </div>
            <a href="{{ route('products.show', $product->slug) }}" class="btn btn-primary btn-xs">Pesan</a>
        </div>
    </div>
</article>
