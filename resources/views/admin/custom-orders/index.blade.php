@extends('layouts.admin')

@section('title', 'Custom Order')
@section('breadcrumb', 'Penjualan')
@section('page_title', 'Custom Order')

@section('content')
    <form method="GET" action="{{ route('admin.custom-orders.index') }}" class="toolbar">
        <input type="search" name="q" value="{{ request('q') }}" class="input" placeholder="Cari acara, produk, atau pelanggan...">
        <select name="status" class="select" data-autosubmit>
            <option value="">Semua status</option>
            @foreach (config('shop.custom_order_statuses') as $value => $label)
                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-outline btn-sm">Terapkan</button>
        @if (request()->hasAny(['q', 'status']))
            <a href="{{ route('admin.custom-orders.index') }}" class="btn btn-ghost btn-sm">Reset</a>
        @endif
        <span class="text-sm text-muted" style="margin-left:auto">{{ $customOrders->total() }} pengajuan</span>
    </form>

    @if ($customOrders->isEmpty())
        <x-empty-state title="Belum ada custom order" text="Pengajuan custom order dari pelanggan akan tampil di sini." icon="🎨" />
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Diajukan</th>
                        <th>Pelanggan</th>
                        <th>Acara</th>
                        <th class="center">Qty</th>
                        <th class="right">Anggaran</th>
                        <th class="right">Penawaran</th>
                        <th>Status</th>
                        <th class="right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($customOrders as $custom)
                        <tr>
                            <td>
                                <a href="{{ route('admin.custom-orders.show', $custom) }}" class="font-semibold">#{{ $custom->id }}</a>
                                <div class="text-xs text-muted">{{ $custom->created_at?->format('d M Y H:i') }}</div>
                            </td>
                            <td>
                                <div class="text-sm">{{ $custom->customer?->user?->name ?? '-' }}</div>
                                <div class="text-xs text-muted">{{ $custom->files_count }} lampiran</div>
                            </td>
                            <td>
                                <div class="text-sm">{{ $custom->event_type }}</div>
                                <div class="text-xs text-muted">{{ $custom->product_type }}</div>
                            </td>
                            <td class="center">{{ $custom->quantity }}</td>
                            <td class="right">{{ $custom->budget ? rupiah($custom->budget) : '-' }}</td>
                            <td class="right font-semibold">{{ $custom->offer_price ? rupiah($custom->offer_price) : '-' }}</td>
                            <td><x-custom-status-badge :status="$custom->status" /></td>
                            <td class="right">
                                <a href="{{ route('admin.custom-orders.show', $custom) }}" class="btn btn-outline btn-xs">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $customOrders->links('partials.pagination') }}
    @endif
@endsection
