@extends('layouts.customer')

@section('title', 'Ajukan Custom Order')
@section('breadcrumb', 'Layanan')
@section('page_title', 'Ajukan Custom Order')

@section('content')
    <div class="content-tight">
        <div class="card">
            <div class="card-header"><h2>Detail Kebutuhan Acara</h2></div>
            <div class="card-body">
                <p class="text-muted text-sm">Isi informasi berikut. Admin akan mengirimkan penawaran harga melalui halaman ini dan notifikasi.</p>

                <form method="POST" action="{{ route('customer.custom-orders.store') }}" enctype="multipart/form-data" novalidate>
                    @csrf

                    <div class="form-row">
                        <div class="form-group">
                            <label for="event_type">Jenis acara <span class="req">*</span></label>
                            <input id="event_type" type="text" name="event_type" value="{{ old('event_type') }}" class="input @error('event_type') is-invalid @enderror" placeholder="Pernikahan, ulang tahun, syukuran..." required maxlength="100">
                            @error('event_type')<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label for="product_type">Jenis produk <span class="req">*</span></label>
                            <input id="product_type" type="text" name="product_type" value="{{ old('product_type') }}" class="input @error('product_type') is-invalid @enderror" placeholder="Hantaran, tumpeng, snack box..." required maxlength="100">
                            @error('product_type')<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="quantity">Jumlah <span class="req">*</span></label>
                            <input id="quantity" type="number" name="quantity" value="{{ old('quantity', 1) }}" class="input @error('quantity') is-invalid @enderror" min="1" max="10000" required>
                            @error('quantity')<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label for="budget">Perkiraan anggaran</label>
                            <input id="budget" type="number" name="budget" value="{{ old('budget') }}" class="input @error('budget') is-invalid @enderror" min="0" step="1000" placeholder="Opsional">
                            @error('budget')<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="event_date">Tanggal acara</label>
                            <input id="event_date" type="date" name="event_date" value="{{ old('event_date') }}" class="input @error('event_date') is-invalid @enderror" min="{{ now()->format('Y-m-d') }}">
                            @error('event_date')<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label for="theme">Tema / warna</label>
                            <input id="theme" type="text" name="theme" value="{{ old('theme') }}" class="input @error('theme') is-invalid @enderror" placeholder="Contoh: rustic hijau emas" maxlength="1000">
                            @error('theme')<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description">Deskripsi kebutuhan <span class="req">*</span></label>
                        <textarea id="description" name="description" class="textarea @error('description') is-invalid @enderror" rows="4" required maxlength="3000" placeholder="Jelaskan detail menu, porsi, dekorasi, dan permintaan khusus lainnya.">{{ old('description') }}</textarea>
                        @error('description')<div class="error-text">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label for="files">Foto referensi</label>
                        <input id="files" type="file" name="files[]" class="input @error('files') is-invalid @enderror @error('files.*') is-invalid @enderror" accept=".jpg,.jpeg,.png,.webp" multiple data-file-preview="#files-preview">
                        <div class="hint">Maksimal 3 foto, masing-masing 4 MB. Format JPG, PNG, atau WEBP.</div>
                        @error('files')<div class="error-text">{{ $message }}</div>@enderror
                        @error('files.*')<div class="error-text">{{ $message }}</div>@enderror
                        <div id="files-preview" style="margin-top:.6rem"></div>
                    </div>

                    <div class="flex gap-sm">
                        <button type="submit" class="btn btn-primary">Kirim Pengajuan</button>
                        <a href="{{ route('customer.custom-orders.index') }}" class="btn btn-ghost">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
