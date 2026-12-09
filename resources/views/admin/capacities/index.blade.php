@extends('layouts.admin')

@section('title', 'Kapasitas Harian')
@section('breadcrumb', 'Operasional')
@section('page_title', 'Kapasitas Harian')

@section('content')
    <div class="page-head">
        <div>
            <p style="margin:0">Atur batas kapasitas per kategori untuk tanggal tertentu. Kosongkan batas = tak terbatas.</p>
        </div>
    </div>

    <div class="toolbar">
        <form method="GET" action="{{ route('admin.capacities.index') }}" class="flex gap-sm flex-wrap" style="flex:1">
            <input type="date" name="date" value="{{ $date }}" class="input">
            <button type="submit" class="btn btn-outline btn-sm">Tampilkan</button>
        </form>
        <form method="POST" action="{{ route('admin.capacities.recalculate') }}" class="flex gap-sm">
            @csrf
            <input type="hidden" name="date" value="{{ $date }}">
            <button type="submit" class="btn btn-outline btn-sm" data-confirm="Rekonsiliasi ulang kapasitas tanggal {{ $date }}?">Rekonsiliasi</button>
        </form>
        <span class="text-sm text-muted">{{ \Illuminate\Support\Carbon::parse($date)->format('d M Y') }}</span>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th class="center">Maksimum</th>
                    <th class="center">Terpakai</th>
                    <th class="center">Sisa</th>
                    <th style="min-width:140px">Pemakaian</th>
                    <th style="min-width:300px">Atur Kapasitas</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                    @php
                        $snapshot = $snapshots[$category->id] ?? ['max' => null, 'reserved' => 0, 'remaining' => null, 'percent' => null];
                        $row = $capacities->get($category->id);
                        $percent = $snapshot['percent'];
                    @endphp
                    <tr>
                        <td>
                            <strong>{{ $category->name }}</strong>
                            <div class="text-xs text-muted">{{ $category->capacity_unit ?: 'unit' }}</div>
                        </td>
                        <td class="center">{{ $snapshot['max'] === null ? 'Tak terbatas' : number_format($snapshot['max']) }}</td>
                        <td class="center">{{ number_format($snapshot['reserved']) }}</td>
                        <td class="center">{{ $snapshot['remaining'] === null ? '∞' : number_format($snapshot['remaining']) }}</td>
                        <td>
                            @if ($percent === null)
                                <span class="text-xs text-muted">Tanpa batas</span>
                            @else
                                <div style="height:8px;border-radius:999px;background:var(--surface-alt);overflow:hidden">
                                    <div style="height:100%;width:{{ min(100, $percent) }}%;background:{{ $percent >= 100 ? 'var(--danger)' : ($percent >= 80 ? 'var(--warning)' : 'var(--brand)') }}"></div>
                                </div>
                                <div class="text-xs text-muted">{{ $percent }}%</div>
                            @endif
                        </td>
                        <td>
                            @if ($row)
                                <form method="POST" action="{{ route('admin.capacities.update', $row) }}" class="flex gap-sm" novalidate>
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="date" value="{{ $date }}">
                                    <input type="hidden" name="category_id" value="{{ $category->id }}">
                                    <input type="number" name="capacity_max" value="{{ $row->capacity_max }}" min="0" max="1000000"
                                           class="input" placeholder="Tak terbatas" style="max-width:140px">
                                    <button type="submit" class="btn btn-outline btn-sm">Simpan</button>
                                </form>
                                <form method="POST" action="{{ route('admin.capacities.destroy', $row) }}" class="mt-1" data-confirm="Hapus kapasitas {{ $category->name }} pada tanggal ini?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-ghost btn-xs" style="color:var(--danger)">Hapus baris</button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('admin.capacities.store') }}" class="flex gap-sm" novalidate>
                                    @csrf
                                    <input type="hidden" name="date" value="{{ $date }}">
                                    <input type="hidden" name="category_id" value="{{ $category->id }}">
                                    <input type="number" name="capacity_max" min="0" max="1000000"
                                           class="input" placeholder="Kosong = tak terbatas" style="max-width:180px">
                                    <button type="submit" class="btn btn-outline btn-sm">Buat</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="alert alert-info mt-3">
        <span class="alert-icon">i</span>
        <div>Jika tidak ada baris kapasitas harian, sistem memakai kapasitas default kategori lalu pengaturan global. Kapasitas tak terbatas ditampilkan sebagai <strong>∞</strong>.</div>
    </div>
@endsection
