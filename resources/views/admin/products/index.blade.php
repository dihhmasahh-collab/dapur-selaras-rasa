@extends('layouts.admin')

@section('title', 'Produk')
@section('breadcrumb', 'Katalog')
@section('page_title', 'Produk')

@section('content')
    <div class="page-head">
        <div>
            <p style="margin:0">Kelola menu, harga dasar, varian, dan gambar produk.</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">+ Produk Baru</a>
    </div>

    <form method="GET" action="{{ route('admin.products.index') }}" class="toolbar">
        <input type="search" name="q" value="{{ request('q') }}" class="input" placeholder="Cari nama produk...">
        <select name="category" class="select" data-autosubmit>
            <option value="">Semua kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <select name="status" class="select" data-autosubmit>
            <option value="">Semua status</option>
            <option value="active" @selected(request('status') === 'active')>Aktif</option>
            <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
        </select>
        <button type="submit" class="btn btn-outline btn-sm">Cari</button>
        @if (request()->hasAny(['q', 'category', 'status']))
            <a href="{{ route('admin.products.index') }}" class="btn btn-ghost btn-sm">Reset</a>
        @endif
        <span class="text-sm text-muted" style="margin-left:auto">{{ $products->total() }} produk</span>
    </form>

    @if ($products->isEmpty())
        <x-empty-state title="Belum ada produk" text="Tambahkan produk pertama untuk mulai berjualan." icon="▧">
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">Tambah Produk</a>
        </x-empty-state>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th class="right">Harga Dasar</th>
                        <th class="center">Varian</th>
                        <th class="center">Min. Order</th>
                        <th class="center">Status</th>
                        <th class="right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td>
                                <div class="flex-center gap-sm">
                                    <div style="width:48px;height:48px;border-radius:10px;overflow:hidden;background:var(--surface-alt);flex:none">
                                        @if ($product->imageUrl())
                                            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" style="width:100%;height:100%;object-fit:cover">
                                        @else
                                            <div style="width:100%;height:100%;display:grid;place-items:center;color:var(--brand)">🍽️</div>
                                        @endif
                                    </div>
                                    <div style="min-width:0">
                                        <strong>{{ $product->name }}</strong>
                                        <div class="text-xs text-muted mono">{{ $product->slug }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $product->category?->name ?? '-' }}</td>
                            <td class="right font-semibold">{{ rupiah($product->price_base) }}</td>
                            <td class="center">{{ $product->variants_count }}</td>
                            <td class="center">{{ $product->min_order }} {{ $product->category?->capacity_unit ?? 'pcs' }}</td>
                            <td class="center">
                                @if ($product->is_active)
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-neutral">Nonaktif</span>
                                @endif
                            </td>
                            <td class="right">
                                <div class="row-actions">
                                    <a href="{{ route('products.show', $product->slug) }}" target="_blank" rel="noopener" class="btn btn-ghost btn-xs">Lihat</a>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-outline btn-xs">Ubah</a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" data-confirm="Nonaktifkan produk {{ $product->name }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-ghost btn-xs" style="color:var(--danger)">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $products->links('partials.pagination') }}
    @endif
@endsection
