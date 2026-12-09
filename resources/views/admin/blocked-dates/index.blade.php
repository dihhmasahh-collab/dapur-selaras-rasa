@extends('layouts.admin')

@section('title', 'Tanggal Libur')
@section('breadcrumb', 'Operasional')
@section('page_title', 'Tanggal Libur')

@section('content')
    <div class="page-head">
        <div>
            <p style="margin:0">Tandai tanggal yang tutup atau tidak menerima pesanan. Tanggal libur tetap tampil di kalender pelanggan.</p>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header"><h2>Tambah Tanggal Libur</h2></div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.blocked-dates.store') }}" novalidate>
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label for="new-date">Tanggal <span class="req">*</span></label>
                        <input id="new-date" type="date" name="date" value="{{ old('date') }}"
                               class="input @error('date') is-invalid @enderror" required>
                        @error('date')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="new-note">Catatan</label>
                        <input id="new-note" type="text" name="note" value="{{ old('note') }}"
                               class="input @error('note') is-invalid @enderror" maxlength="255" placeholder="Contoh: libur Idul Fitri">
                        @error('note')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="flex-between gap-sm flex-wrap">
                    <label class="checkbox">
                        <input type="checkbox" name="is_closed" value="1" @checked(old('is_closed', true))>
                        Tutup penuh (tidak menerima pesanan)
                    </label>
                    <button type="submit" class="btn btn-primary">+ Tambah Tanggal</button>
                </div>
            </form>
        </div>
    </div>

    @if ($blockedDates->isEmpty())
        <x-empty-state title="Belum ada tanggal libur" text="Semua tanggal saat ini menerima pesanan." icon="🚫" />
    @else
        <div class="stack">
            @foreach ($blockedDates as $blocked)
                <div class="card">
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.blocked-dates.update', $blocked) }}" novalidate>
                            @csrf
                            @method('PUT')
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Tanggal</label>
                                    <input type="date" name="date" value="{{ $blocked->date?->format('Y-m-d') }}" class="input" required>
                                </div>
                                <div class="form-group">
                                    <label>Catatan</label>
                                    <input type="text" name="note" value="{{ $blocked->note }}" class="input" maxlength="255">
                                </div>
                            </div>
                            <div class="flex-between gap-sm flex-wrap">
                                <label class="checkbox">
                                    <input type="checkbox" name="is_closed" value="1" @checked($blocked->is_closed)>
                                    Tutup penuh
                                </label>
                                <div class="btn-group">
                                    <button type="submit" class="btn btn-outline btn-sm">Simpan</button>
                                </div>
                            </div>
                        </form>
                        <div class="flex-between mt-1 gap-sm flex-wrap">
                            <span class="badge {{ $blocked->is_closed ? 'badge-danger' : 'badge-warning' }}">
                                {{ $blocked->is_closed ? 'Tutup penuh' : 'Tutup sebagian' }}
                            </span>
                            <form method="POST" action="{{ route('admin.blocked-dates.destroy', $blocked) }}" data-confirm="Hapus tanggal libur ini?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-ghost btn-xs" style="color:var(--danger)">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        {{ $blockedDates->links('partials.pagination') }}
    @endif
@endsection
