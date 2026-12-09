@php($address ??= null)
<div class="form-row">
    <div class="form-group">
        <label>Label alamat</label>
        <input type="text" name="label" value="{{ old('label', $address?->label) }}" class="input" placeholder="Rumah, Kantor, dll." maxlength="50">
    </div>
    <div class="form-group">
        <label>Nama penerima <span class="req">*</span></label>
        <input type="text" name="recipient_name" value="{{ old('recipient_name', $address?->recipient_name ?? auth()->user()->name) }}" class="input" required maxlength="100">
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label>Nomor telepon <span class="req">*</span></label>
        <input type="text" name="phone" value="{{ old('phone', $address?->phone ?? auth()->user()->phone) }}" class="input" required maxlength="20" placeholder="08xxxxxxxxxx">
    </div>
    <div class="form-group">
        <label>Area pengiriman</label>
        <select name="delivery_area_id" class="select">
            <option value="">Pilih area</option>
            @foreach ($areas as $area)
                <option value="{{ $area->id }}" @selected((string) old('delivery_area_id', $address?->delivery_area_id) === (string) $area->id)>
                    {{ $area->name }} — {{ rupiah($area->shipping_cost) }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="form-group">
    <label>Alamat lengkap <span class="req">*</span></label>
    <textarea name="address_line" class="textarea" rows="3" required maxlength="500" placeholder="Jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota">{{ old('address_line', $address?->address_line) }}</textarea>
</div>

<div class="form-row">
    <div class="form-group">
        <label>Kode pos</label>
        <input type="text" name="postal_code" value="{{ old('postal_code', $address?->postal_code) }}" class="input" maxlength="10">
    </div>
    <div class="form-group" style="display:flex;align-items:flex-end">
        <label class="checkbox">
            <input type="checkbox" name="is_default" value="1" @checked(old('is_default', $address?->is_default))>
            Jadikan alamat utama
        </label>
    </div>
</div>
