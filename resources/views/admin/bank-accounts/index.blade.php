@extends('layouts.admin')

@section('title', 'Rekening Bank')
@section('breadcrumb', 'Operasional')
@section('page_title', 'Rekening Bank')

@section('content')
    <div class="page-head">
        <div>
            <p style="margin:0">Rekening aktif akan ditampilkan kepada pelanggan pada halaman pembayaran.</p>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header"><h2>Tambah Rekening</h2></div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.bank-accounts.store') }}" novalidate>
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label for="new-bank">Nama bank <span class="req">*</span></label>
                        <input id="new-bank" type="text" name="bank_name" value="{{ old('bank_name') }}" class="input @error('bank_name') is-invalid @enderror" required maxlength="100" placeholder="BCA, Mandiri, BRI...">
                        @error('bank_name')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="new-number">Nomor rekening <span class="req">*</span></label>
                        <input id="new-number" type="text" name="account_number" value="{{ old('account_number') }}" class="input mono @error('account_number') is-invalid @enderror" required maxlength="50">
                        @error('account_number')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="new-holder">Atas nama <span class="req">*</span></label>
                        <input id="new-holder" type="text" name="account_holder" value="{{ old('account_holder') }}" class="input @error('account_holder') is-invalid @enderror" required maxlength="150">
                        @error('account_holder')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="new-sort">Urutan</label>
                        <input id="new-sort" type="number" name="sort_order" value="{{ old('sort_order', 0) }}" class="input @error('sort_order') is-invalid @enderror" min="0" max="1000">
                        @error('sort_order')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="flex-between gap-sm flex-wrap">
                    <label class="checkbox"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))> Tampilkan ke pelanggan</label>
                    <button type="submit" class="btn btn-primary">+ Tambah Rekening</button>
                </div>
            </form>
        </div>
    </div>

    @if ($banks->isEmpty())
        <x-empty-state title="Belum ada rekening" text="Tambahkan rekening untuk menerima transfer pembayaran." icon="🏦" />
    @else
        <div class="stack">
            @foreach ($banks as $bank)
                <div class="card">
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.bank-accounts.update', $bank) }}" novalidate>
                            @csrf
                            @method('PUT')
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Nama bank <span class="req">*</span></label>
                                    <input type="text" name="bank_name" value="{{ $bank->bank_name }}" class="input" required maxlength="100">
                                </div>
                                <div class="form-group">
                                    <label>Nomor rekening <span class="req">*</span></label>
                                    <input type="text" name="account_number" value="{{ $bank->account_number }}" class="input mono" required maxlength="50">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Atas nama <span class="req">*</span></label>
                                    <input type="text" name="account_holder" value="{{ $bank->account_holder }}" class="input" required maxlength="150">
                                </div>
                                <div class="form-group">
                                    <label>Urutan</label>
                                    <input type="number" name="sort_order" value="{{ $bank->sort_order }}" class="input" min="0" max="1000">
                                </div>
                            </div>
                            <div class="flex-between gap-sm flex-wrap">
                                <label class="checkbox"><input type="checkbox" name="is_active" value="1" @checked($bank->is_active)> Tampilkan ke pelanggan</label>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-ghost btn-sm" data-copy="{{ $bank->account_number }}">Salin nomor</button>
                                    <button type="submit" class="btn btn-outline btn-sm">Simpan</button>
                                </div>
                            </div>
                        </form>
                        <div class="flex-between mt-1">
                            <span class="badge {{ $bank->is_active ? 'badge-success' : 'badge-neutral' }}">{{ $bank->is_active ? 'Aktif' : 'Disembunyikan' }}</span>
                            <form method="POST" action="{{ route('admin.bank-accounts.destroy', $bank) }}" data-confirm="Hapus rekening {{ $bank->bank_name }}?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-ghost btn-xs" style="color:var(--danger)">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        {{ $banks->links('partials.pagination') }}
    @endif
@endsection
