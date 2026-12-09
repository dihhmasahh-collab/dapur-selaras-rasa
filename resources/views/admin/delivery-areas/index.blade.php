@extends('layouts.admin')

@section('title', 'Area Pengiriman')
@section('breadcrumb', 'Operasional')
@section('page_title', 'Area Pengiriman')

@section('content')
    <div class="page-head">
        <div>
            <p style="margin:0">Atur area pengiriman beserta tarif ongkos kirim.</p>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header"><h2>Tambah Area</h2></div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.delivery-areas.store') }}" novalidate>
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label for="new-name">Nama area <span class="req">*</span></label>
                        <input id="new-name" type="text" name="name" value="{{ old('name') }}" class="input @error('name') is-invalid @enderror" required maxlength="100" placeholder="Contoh: Kecamatan Sukamaju">
                        @error('name')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="new-cost">Ongkos kirim <span class="req">*</span></label>
                        <input id="new-cost" type="number" step="0.01" name="shipping_cost" value="{{ old('shipping_cost', 0) }}" class="input @error('shipping_cost') is-invalid @enderror" required min="0">
                        @error('shipping_cost')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="flex-between gap-sm flex-wrap">
                    <label class="checkbox"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))> Aktifkan area ini</label>
                    <button type="submit" class="btn btn-primary">+ Tambah Area</button>
                </div>
            </form>
        </div>
    </div>

    @if ($areas->isEmpty())
        <x-empty-state title="Belum ada area pengiriman" text="Tambahkan area agar pelanggan dapat memilih pengiriman." icon="🚚" />
    @else
        <div class="stack">
            @foreach ($areas as $area)
                <div class="card">
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.delivery-areas.update', $area) }}" novalidate>
                            @csrf
                            @method('PUT')
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Nama area <span class="req">*</span></label>
                                    <input type="text" name="name" value="{{ $area->name }}" class="input" required maxlength="100">
                                </div>
                                <div class="form-group">
                                    <label>Ongkos kirim <span class="req">*</span></label>
                                    <input type="number" step="0.01" name="shipping_cost" value="{{ money_input($area->shipping_cost) }}" class="input" required min="0">
                                </div>
                            </div>
                            <div class="flex-between gap-sm flex-wrap">
                                <label class="checkbox"><input type="checkbox" name="is_active" value="1" @checked($area->is_active)> Aktif</label>
                                <button type="submit" class="btn btn-outline btn-sm">Simpan</button>
                            </div>
                        </form>
                        <div class="flex-between mt-1">
                            <span class="badge {{ $area->is_active ? 'badge-success' : 'badge-neutral' }}">{{ $area->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                            <form method="POST" action="{{ route('admin.delivery-areas.destroy', $area) }}" data-confirm="Hapus area {{ $area->name }}?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-ghost btn-xs" style="color:var(--danger)">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        {{ $areas->links('partials.pagination') }}
    @endif
@endsection
