@extends('layouts.admin')

@section('title', 'Pengaturan')
@section('breadcrumb', 'Sistem')
@section('page_title', 'Pengaturan Website')

@section('content')
    <div class="page-head">
        <div>
            <p style="margin:0">Informasi toko, kontak, pembayaran, dan kapasitas default. Perubahan langsung berlaku di situs.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" novalidate>
        @csrf
        @method('PUT')

        <div class="grid grid-2" style="align-items:start">
            <div class="stack">
                <div class="card">
                    <div class="card-header"><h2>Identitas Bisnis</h2></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="store_name">Nama toko <span class="req">*</span></label>
                            <input id="store_name" type="text" name="values[store_name]" value="{{ old('values.store_name', $values['store_name'] ?? '') }}" class="input" maxlength="150">
                        </div>
                        <div class="form-group">
                            <label for="brand_tagline">Tagline</label>
                            <input id="brand_tagline" type="text" name="values[brand_tagline]" value="{{ old('values.brand_tagline', $values['brand_tagline'] ?? '') }}" class="input" maxlength="200">
                        </div>
                        <div class="form-group" style="margin-bottom:0">
                            <label for="brand_description">Deskripsi singkat</label>
                            <textarea id="brand_description" name="values[brand_description]" class="textarea" rows="4" maxlength="2000">{{ old('values.brand_description', $values['brand_description'] ?? '') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><h2>Kontak</h2></div>
                    <div class="card-body">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="whatsapp_number">Nomor WhatsApp</label>
                                <input id="whatsapp_number" type="text" name="values[whatsapp_number]" value="{{ old('values.whatsapp_number', $values['whatsapp_number'] ?? '') }}" class="input" maxlength="30" placeholder="08xxxxxxxxxx">
                                <div class="hint">Kosongkan jika belum tersedia. Tombol WhatsApp akan disembunyikan.</div>
                            </div>
                            <div class="form-group">
                                <label for="contact_email">Email kontak</label>
                                <input id="contact_email" type="email" name="values[contact_email]" value="{{ old('values.contact_email', $values['contact_email'] ?? '') }}" class="input" maxlength="150">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="business_address">Alamat usaha</label>
                            <textarea id="business_address" name="values[business_address]" class="textarea" rows="3" maxlength="1000">{{ old('values.business_address', $values['business_address'] ?? '') }}</textarea>
                        </div>
                        <div class="form-row">
                            <div class="form-group" style="margin-bottom:0">
                                <label for="instagram_url">URL Instagram</label>
                                <input id="instagram_url" type="text" name="values[instagram_url]" value="{{ old('values.instagram_url', $values['instagram_url'] ?? '') }}" class="input" maxlength="255" placeholder="https://instagram.com/...">
                            </div>
                            <div class="form-group" style="margin-bottom:0">
                                <label for="operational_hours">Jam operasional</label>
                                <input id="operational_hours" type="text" name="values[operational_hours]" value="{{ old('values.operational_hours', $values['operational_hours'] ?? '') }}" class="input" maxlength="150" placeholder="Senin–Sabtu 08.00–17.00">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="stack">
                <div class="card">
                    <div class="card-header"><h2>Pembayaran</h2></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="dp_percentage">Persentase DP default</label>
                            <input id="dp_percentage" type="number" step="0.01" name="values[payment.dp_percentage]" value="{{ old('values.payment.dp_percentage', $values['payment.dp_percentage'] ?? '') }}" class="input" min="0" max="100" placeholder="50">
                            <div class="hint">Dipakai saat pelanggan memilih skema DP. Kosong = 50%.</div>
                        </div>
                        <label class="checkbox">
                            <input type="checkbox" name="values[cod_enabled]" value="1"
                                   @checked((string) old('values.cod_enabled', $values['cod_enabled'] ?? '0') === '1')>
                            Aktifkan pembayaran COD
                        </label>
                        <div class="hint">COD disembunyikan dari pelanggan selama tidak diaktifkan.</div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><h2>Kapasitas</h2></div>
                    <div class="card-body">
                        <div class="form-group" style="margin-bottom:0">
                            <label for="default_daily">Kapasitas default harian</label>
                            <input id="default_daily" type="number" name="values[capacity.default_daily]" value="{{ old('values.capacity.default_daily', $values['capacity.default_daily'] ?? '') }}" class="input" min="0" placeholder="Kosong = tak terbatas">
                            <div class="hint">Dipakai jika kategori tidak punya kapasitas default dan tidak ada pengaturan harian.</div>
                        </div>
                    </div>
                </div>

                <div class="card card-pad">
                    <p class="text-sm text-muted">Pengaturan disimpan sebagai data konfigurasi. Perubahan langsung memengaruhi tampilan publik dan proses pemesanan.</p>
                    <button type="submit" class="btn btn-primary btn-block">Simpan Pengaturan</button>
                </div>
            </div>
        </div>
    </form>
@endsection
