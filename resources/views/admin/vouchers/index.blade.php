@extends('layouts.admin')

@section('title', 'Voucher')
@section('breadcrumb', 'Marketing')
@section('page_title', 'Voucher')

@section('content')
    <div class="page-head">
        <div>
            <p style="margin:0">Buat kode diskon dengan batas waktu, kuota, dan minimal belanja.</p>
        </div>
        <form method="GET" action="{{ route('admin.vouchers.index') }}" class="flex gap-sm">
            <input type="search" name="q" value="{{ request('q') }}" class="input" placeholder="Cari kode...">
            <button type="submit" class="btn btn-outline btn-sm">Cari</button>
            @if (request('q'))
                <a href="{{ route('admin.vouchers.index') }}" class="btn btn-ghost btn-sm">Reset</a>
            @endif
        </form>
    </div>

    <div class="card mb-3">
        <div class="card-header"><h2>Buat Voucher Baru</h2></div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.vouchers.store') }}" novalidate>
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label for="new-code">Kode <span class="req">*</span></label>
                        <input id="new-code" type="text" name="code" value="{{ old('code') }}" class="input mono @error('code') is-invalid @enderror" required maxlength="50" placeholder="HEMAT10">
                        @error('code')<div class="error-text">{{ $message }}</div>@enderror
                        <div class="hint">Huruf, angka, garis bawah, atau tanda hubung. Disimpan dalam huruf besar.</div>
                    </div>
                    <div class="form-group">
                        <label for="new-type">Tipe diskon <span class="req">*</span></label>
                        <select id="new-type" name="type" class="select @error('type') is-invalid @enderror" required>
                            <option value="percent" @selected(old('type') === 'percent')>Persen (%)</option>
                            <option value="fixed" @selected(old('type') === 'fixed')>Nominal (Rp)</option>
                        </select>
                        @error('type')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="new-value">Nilai diskon <span class="req">*</span></label>
                        <input id="new-value" type="number" step="0.01" name="value" value="{{ old('value') }}" class="input @error('value') is-invalid @enderror" required min="0">
                        @error('value')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="new-min">Minimal belanja <span class="req">*</span></label>
                        <input id="new-min" type="number" step="0.01" name="min_purchase" value="{{ old('min_purchase', 0) }}" class="input @error('min_purchase') is-invalid @enderror" required min="0">
                        @error('min_purchase')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="new-max">Maksimal diskon</label>
                        <input id="new-max" type="number" step="0.01" name="max_discount" value="{{ old('max_discount') }}" class="input @error('max_discount') is-invalid @enderror" min="0" placeholder="Kosong = tanpa batas">
                        @error('max_discount')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="new-quota">Kuota pemakaian</label>
                        <input id="new-quota" type="number" name="quota" value="{{ old('quota') }}" class="input @error('quota') is-invalid @enderror" min="1" placeholder="Kosong = tanpa batas">
                        @error('quota')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="new-per-customer">Batas per pelanggan</label>
                        <input id="new-per-customer" type="number" name="per_customer_limit" value="{{ old('per_customer_limit') }}" class="input @error('per_customer_limit') is-invalid @enderror" min="1" placeholder="Kosong = tanpa batas">
                        @error('per_customer_limit')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group" style="display:flex;align-items:flex-end">
                        <label class="checkbox">
                            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                            Aktifkan voucher
                        </label>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="new-starts">Mulai berlaku</label>
                        <input id="new-starts" type="datetime-local" name="starts_at" value="{{ old('starts_at') }}" class="input @error('starts_at') is-invalid @enderror">
                        @error('starts_at')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="new-expires">Berakhir</label>
                        <input id="new-expires" type="datetime-local" name="expires_at" value="{{ old('expires_at') }}" class="input @error('expires_at') is-invalid @enderror">
                        @error('expires_at')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Buat Voucher</button>
            </form>
        </div>
    </div>

    @if ($vouchers->isEmpty())
        <x-empty-state title="Belum ada voucher" text="Buat kode promo untuk menarik pelanggan." icon="🎟️" />
    @else
        <div class="stack">
            @foreach ($vouchers as $voucher)
                <div class="card">
                    <div class="card-header">
                        <div class="flex-center gap-sm flex-wrap">
                            <strong class="mono" style="font-size:1.05rem">{{ $voucher->code }}</strong>
                            <span class="badge {{ $voucher->type === 'percent' ? 'badge-info' : 'badge-brand' }}">
                                {{ $voucher->type === 'percent' ? rtrim(rtrim(number_format((float) $voucher->value, 2, ',', '.'), '0'), ',') . '%' : rupiah($voucher->value) }}
                            </span>
                            @if (! $voucher->is_active)
                                <span class="badge badge-neutral">Nonaktif</span>
                            @elseif ($voucher->isExpired())
                                <span class="badge badge-danger">Kedaluwarsa</span>
                            @else
                                <span class="badge badge-success">Aktif</span>
                            @endif
                        </div>
                        <span class="text-sm text-muted">
                            Terpakai {{ $voucher->used_count }}{{ $voucher->quota ? ' / ' . $voucher->quota : '' }}
                        </span>
                    </div>
                    <div class="card-body">
                        <div class="flex gap-lg flex-wrap text-sm mb-2">
                            <div><span class="text-muted">Min. belanja:</span> <strong>{{ rupiah($voucher->min_purchase) }}</strong></div>
                            <div><span class="text-muted">Maks. diskon:</span> <strong>{{ $voucher->max_discount ? rupiah($voucher->max_discount) : 'Tanpa batas' }}</strong></div>
                            <div><span class="text-muted">Per pelanggan:</span> <strong>{{ $voucher->per_customer_limit ?? 'Tanpa batas' }}</strong></div>
                            <div><span class="text-muted">Periode:</span> <strong>{{ $voucher->starts_at?->format('d M Y') ?? 'Sekarang' }} — {{ $voucher->expires_at?->format('d M Y') ?? 'Tanpa batas' }}</strong></div>
                        </div>

                        <details>
                            <summary class="btn btn-outline btn-sm" style="cursor:pointer">Ubah Voucher</summary>
                            <form method="POST" action="{{ route('admin.vouchers.update', $voucher) }}" class="mt-2" novalidate>
                                @csrf
                                @method('PUT')
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Kode <span class="req">*</span></label>
                                        <input type="text" name="code" value="{{ $voucher->code }}" class="input mono" required maxlength="50">
                                    </div>
                                    <div class="form-group">
                                        <label>Tipe diskon <span class="req">*</span></label>
                                        <select name="type" class="select" required>
                                            <option value="percent" @selected($voucher->type === 'percent')>Persen (%)</option>
                                            <option value="fixed" @selected($voucher->type === 'fixed')>Nominal (Rp)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Nilai diskon <span class="req">*</span></label>
                                        <input type="number" step="0.01" name="value" value="{{ money_input($voucher->value) }}" class="input" required min="0">
                                    </div>
                                    <div class="form-group">
                                        <label>Minimal belanja <span class="req">*</span></label>
                                        <input type="number" step="0.01" name="min_purchase" value="{{ money_input($voucher->min_purchase) }}" class="input" required min="0">
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Maksimal diskon</label>
                                        <input type="number" step="0.01" name="max_discount" value="{{ $voucher->max_discount !== null ? money_input($voucher->max_discount) : '' }}" class="input" min="0" placeholder="Kosong = tanpa batas">
                                    </div>
                                    <div class="form-group">
                                        <label>Kuota</label>
                                        <input type="number" name="quota" value="{{ $voucher->quota }}" class="input" min="1" placeholder="Kosong = tanpa batas">
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Batas per pelanggan</label>
                                        <input type="number" name="per_customer_limit" value="{{ $voucher->per_customer_limit }}" class="input" min="1" placeholder="Kosong = tanpa batas">
                                    </div>
                                    <div class="form-group" style="display:flex;align-items:flex-end">
                                        <label class="checkbox"><input type="checkbox" name="is_active" value="1" @checked($voucher->is_active)> Aktifkan</label>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Mulai berlaku</label>
                                        <input type="datetime-local" name="starts_at" value="{{ $voucher->starts_at?->format('Y-m-d\TH:i') }}" class="input">
                                    </div>
                                    <div class="form-group">
                                        <label>Berakhir</label>
                                        <input type="datetime-local" name="expires_at" value="{{ $voucher->expires_at?->format('Y-m-d\TH:i') }}" class="input">
                                    </div>
                                </div>
                                <div class="flex gap-sm">
                                    <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                                </div>
                            </form>
                        </details>
                    </div>
                    <div class="card-footer flex-between">
                        <span class="text-xs text-muted">Dibuat {{ $voucher->created_at?->format('d M Y') }}</span>
                        <form method="POST" action="{{ route('admin.vouchers.destroy', $voucher) }}" data-confirm="Hapus voucher {{ $voucher->code }}?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-ghost btn-xs" style="color:var(--danger)">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
        {{ $vouchers->links('partials.pagination') }}
    @endif
@endsection
