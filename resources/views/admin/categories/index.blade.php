@extends('layouts.admin')

@section('title', 'Kategori')
@section('breadcrumb', 'Katalog')
@section('page_title', 'Kategori')

@section('content')
    <div class="page-head">
        <div>
            <p style="margin:0">Kelola kategori produk, satuan kapasitas, dan batas harian.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">+ Kategori Baru</a>
    </div>

    <form method="GET" action="{{ route('admin.categories.index') }}" class="toolbar">
        <input type="search" name="q" value="{{ request('q') }}" class="input" placeholder="Cari nama kategori...">
        <button type="submit" class="btn btn-outline btn-sm">Cari</button>
        @if (request('q'))
            <a href="{{ route('admin.categories.index') }}" class="btn btn-ghost btn-sm">Reset</a>
        @endif
        <span class="text-sm text-muted" style="margin-left:auto">{{ $categories->total() }} kategori</span>
    </form>

    @if ($categories->isEmpty())
        <x-empty-state title="Belum ada kategori" text="Tambahkan kategori pertama untuk mulai mengelola produk." icon="▤">
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm">Tambah Kategori</a>
        </x-empty-state>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th>Satuan Kapasitas</th>
                        <th class="center">Default / Hari</th>
                        <th class="center">Produk</th>
                        <th class="center">Urutan</th>
                        <th class="center">Status</th>
                        <th class="right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td>
                                <div class="flex-center gap-sm">
                                    <div style="width:44px;height:44px;border-radius:10px;overflow:hidden;background:var(--surface-alt);flex:none">
                                        @if ($category->image_path)
                                            <img src="{{ asset('storage/' . ltrim($category->image_path, '/')) }}" alt="{{ $category->name }}" style="width:100%;height:100%;object-fit:cover">
                                        @else
                                            <div style="width:100%;height:100%;display:grid;place-items:center;color:var(--brand)">▤</div>
                                        @endif
                                    </div>
                                    <div style="min-width:0">
                                        <strong>{{ $category->name }}</strong>
                                        <div class="text-xs text-muted mono">{{ $category->slug }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $category->capacity_unit ?: '-' }}</td>
                            <td class="center">{{ $category->default_daily_capacity !== null ? number_format($category->default_daily_capacity) : 'Tak terbatas' }}</td>
                            <td class="center">{{ $category->products_count }}</td>
                            <td class="center">{{ $category->sort_order }}</td>
                            <td class="center">
                                @if ($category->is_active)
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-neutral">Nonaktif</span>
                                @endif
                            </td>
                            <td class="right">
                                <div class="row-actions">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-outline btn-xs">Ubah</a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="Hapus kategori {{ $category->name }}?">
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
        {{ $categories->links('partials.pagination') }}
    @endif
@endsection
