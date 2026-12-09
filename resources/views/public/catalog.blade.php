@extends('layouts.public')

@section('title', 'Katalog Produk — ' . setting('store_name', 'Dapur Selaras Rasa'))
@section('meta_description', 'Jelajahi katalog hantaran, tumpeng, kue, snack box, nasi box, dan parsel.')

@section('content')
    <section class="section-tight" style="background:#fff;border-bottom:1px solid var(--line)">
        <div class="container">
            <div class="page-head" style="margin-bottom:1rem">
                <div>
                    <span class="eyebrow" style="text-transform:uppercase;letter-spacing:.12em;font-size:.74rem;font-weight:700;color:var(--accent-600)">Katalog</span>
                    <h1 style="margin:.2rem 0">Pilih menu untuk acara Anda</h1>
                    <p>{{ $products->total() }} produk tersedia{{ $selectedCategory ? ' di kategori ' . $selectedCategory->name : '' }}.</p>
                </div>
            </div>

            <form method="GET" action="{{ route('products.index') }}" class="toolbar" style="margin-bottom:0">
                <input type="search" name="q" value="{{ request('q') }}" class="input" placeholder="Cari produk..." style="min-width:240px">
                <select name="category" class="select" data-autosubmit>
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }} ({{ $category->products_count }})</option>
                    @endforeach
                </select>
                <select name="sort" class="select" data-autosubmit>
                    <option value="">Terbaru</option>
                    <option value="price_asc" @selected(request('sort') === 'price_asc')>Harga terendah</option>
                    <option value="price_desc" @selected(request('sort') === 'price_desc')>Harga tertinggi</option>
                    <option value="name" @selected(request('sort') === 'name')>Nama A-Z</option>
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Terapkan</button>
                @if (request()->hasAny(['q', 'category', 'sort', 'price_min', 'price_max']))
                    <a href="{{ route('products.index') }}" class="btn btn-ghost btn-sm">Reset</a>
                @endif
            </form>
        </div>
    </section>

    <section class="section-tight">
        <div class="container">
            @if ($products->isEmpty())
                <x-empty-state title="Produk tidak ditemukan" text="Coba ubah kata kunci atau filter kategori." icon="🔎">
                    <a href="{{ route('products.index') }}" class="btn btn-outline btn-sm">Lihat semua produk</a>
                </x-empty-state>
            @else
                <div class="grid grid-4">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
                {{ $products->links() }}
            @endif
        </div>
    </section>
@endsection
