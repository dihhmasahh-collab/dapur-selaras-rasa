@extends('layouts.customer')

@section('title', 'Checkout')
@section('breadcrumb', 'Belanja')
@section('page_title', 'Checkout')

@section('content')
    <form method="POST" action="{{ route('customer.checkout.store') }}" novalidate>
        @csrf
        <div class="grid" style="grid-template-columns:1.5fr .85fr;align-items:start;gap:1.25rem">
            <div class="stack">
                <div class="card">
                    <div class="card-header"><h2>Detail Acara &amp; Pengiriman</h2></div>
                    <div class="card-body">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="event_date">Tanggal acara <span class="req">*</span></label>
                                <input id="event_date" type="date" name="event_date" value="{{ old('event_date') }}" class="input @error('event_date') is-invalid @enderror" min="{{ now()->format('Y-m-d') }}" required>
                                @error('event_date')<div class="error-text">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label>Metode pengiriman <span class="req">*</span></label>
                                <div class="flex gap" style="padding-top:.35rem">
                                    <label class="radio">
                                        <input type="radio" name="delivery_method" value="delivery" data-method @checked(old('delivery_method', 'delivery') === 'delivery') required>
                                        Dikirim
                                    </label>
                                    <label class="radio">
                                        <input type="radio" name="delivery_method" value="pickup" data-method @checked(old('delivery_method') === 'pickup') required>
                                        Ambil sendiri
                                    </label>
                                </div>
                                @error('delivery_method')<div class="error-text">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        @if ($addresses->isNotEmpty())
                            <div class="form-group">
                                <label for="address_id">Gunakan alamat tersimpan</label>
                                <select id="address_id" name="address_id" class="select">
                                    <option value="">Isi manual</option>
                                    @foreach ($addresses as $address)
                                        <option value="{{ $address->id }}"
                                            data-name="{{ $address->recipient_name }}"
                                            data-phone="{{ $address->phone }}"
                                            data-line="{{ $address->address_line }}"
                                            data-area="{{ $address->delivery_area_id }}"
                                            @selected((string) old('address_id') === (string) $address->id)>
                                            {{ $address->label ?: 'Alamat' }} — {{ $address->recipient_name }} ({{ $address->address_line }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="form-row">
                            <div class="form-group">
                                <label for="recipient_name">Nama penerima <span class="req">*</span></label>
                                <input id="recipient_name" type="text" name="recipient_name" value="{{ old('recipient_name', auth()->user()->name) }}" class="input @error('recipient_name') is-invalid @enderror" required maxlength="100">
                                @error('recipient_name')<div class="error-text">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="recipient_phone">Telepon penerima <span class="req">*</span></label>
                                <input id="recipient_phone" type="text" name="recipient_phone" value="{{ old('recipient_phone', auth()->user()->phone) }}" class="input @error('recipient_phone') is-invalid @enderror" required maxlength="20">
                                @error('recipient_phone')<div class="error-text">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="form-group" data-delivery-only>
                            <label for="delivery_area_id">Area pengiriman <span class="req">*</span></label>
                            <select id="delivery_area_id" name="delivery_area_id" class="select @error('delivery_area_id') is-invalid @enderror" data-area-select>
                                <option value="">Pilih area</option>
                                @foreach ($areas as $area)
                                    <option value="{{ $area->id }}" data-cost="{{ (float) $area->shipping_cost }}" @selected((string) old('delivery_area_id') === (string) $area->id)>
                                        {{ $area->name }} — {{ rupiah($area->shipping_cost) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('delivery_area_id')<div class="error-text">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group" data-delivery-only>
                            <label for="delivery_address">Alamat pengiriman <span class="req">*</span></label>
                            <textarea id="delivery_address" name="delivery_address" class="textarea @error('delivery_address') is-invalid @enderror" rows="3" maxlength="500">{{ old('delivery_address') }}</textarea>
                            @error('delivery_address')<div class="error-text">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group">
                            <label for="notes">Catatan pesanan</label>
                            <textarea id="notes" name="notes" class="textarea" rows="2" maxlength="1000" placeholder="Permintaan khusus, tulisan pada hantaran, dll.">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><h2>Pembayaran</h2></div>
                    <div class="card-body">
                        <span class="label">Metode pembayaran <span class="req">*</span></span>
                        <div class="stack" style="margin-bottom:1rem">
                            <label class="checkbox" style="padding:.55rem .75rem;border:1px solid var(--line);border-radius:10px;width:100%;justify-content:space-between">
                                <span class="flex-center gap-sm">
                                    <input type="radio" name="payment_method" value="bank_transfer" @checked(old('payment_method', 'bank_transfer') === 'bank_transfer') required>
                                    Transfer Bank
                                </span>
                                <span class="text-xs text-muted">Verifikasi manual</span>
                            </label>
                            <label class="checkbox" style="padding:.55rem .75rem;border:1px solid var(--line);border-radius:10px;width:100%;justify-content:space-between">
                                <span class="flex-center gap-sm">
                                    <input type="radio" name="payment_method" value="e_wallet" @checked(old('payment_method') === 'e_wallet') required>
                                    E-Wallet
                                </span>
                                <span class="text-xs text-muted">Transfer ke e-wallet</span>
                            </label>
                            @if ($codEnabled)
                                <label class="checkbox" style="padding:.55rem .75rem;border:1px solid var(--line);border-radius:10px;width:100%;justify-content:space-between">
                                    <span class="flex-center gap-sm">
                                        <input type="radio" name="payment_method" value="cod" @checked(old('payment_method') === 'cod') required>
                                        COD (Bayar di Tempat)
                                    </span>
                                    <span class="text-xs text-muted">Tanpa bukti transfer</span>
                                </label>
                            @endif
                        </div>
                        @error('payment_method')<div class="error-text">{{ $message }}</div>@enderror

                        <span class="label">Skema pembayaran <span class="req">*</span></span>
                        <div class="flex gap" style="margin-bottom:1rem">
                            <label class="radio">
                                <input type="radio" name="payment_scheme" value="full" @checked(old('payment_scheme', 'full') === 'full') required>
                                Bayar penuh
                            </label>
                            <label class="radio">
                                <input type="radio" name="payment_scheme" value="dp" @checked(old('payment_scheme') === 'dp') required>
                                DP {{ rtrim(rtrim(number_format((float) $dpPercentage, 2, ',', '.'), '0'), ',') }}%
                            </label>
                        </div>
                        @error('payment_scheme')<div class="error-text">{{ $message }}</div>@enderror

                        <div class="form-group" style="margin-bottom:0">
                            <label for="voucher_code">Kode voucher</label>
                            <input id="voucher_code" type="text" name="voucher_code" value="{{ old('voucher_code') }}" class="input mono @error('voucher_code') is-invalid @enderror" placeholder="Opsional" maxlength="50">
                            @error('voucher_code')<div class="error-text">{{ $message }}</div>@enderror
                            <div class="hint">Voucher akan divalidasi saat pesanan dibuat.</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card sticky-col">
                <div class="card-header"><h2>Ringkasan Pesanan</h2></div>
                <div class="card-body">
                    @foreach ($items as $item)
                        @php($lineTotal = ((float) $item->variant->product->price_base + (float) $item->variant->price_adjustment) * $item->quantity)
                        <div class="price-line text-sm">
                            <span>{{ $item->variant->product->name }} <span class="text-muted">×{{ $item->quantity }}</span></span>
                            <span>{{ rupiah($lineTotal) }}</span>
                        </div>
                    @endforeach
                    <hr>
                    <div class="price-line"><span>Subtotal</span><strong>{{ rupiah($subtotal) }}</strong></div>
                    <div class="price-line"><span>Ongkir</span><span id="shipping-preview">{{ rupiah(0) }}</span></div>
                    <div class="price-line"><span>Voucher</span><span class="text-muted text-xs">Dihitung otomatis</span></div>
                    <div class="price-line total"><span>Perkiraan Total</span><span id="total-preview">{{ rupiah($subtotal) }}</span></div>
                    <p class="text-xs text-muted" style="margin:.6rem 0 1rem">Total final ditentukan server setelah voucher dan ongkir divalidasi.</p>
                    <button type="submit" class="btn btn-primary btn-lg btn-block">Buat Pesanan</button>
                    <a href="{{ route('customer.cart') }}" class="btn btn-ghost btn-block mt-1">Kembali ke Keranjang</a>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    (function () {
        var subtotal = {{ (float) $subtotal }};
        var areaSelect = document.querySelector('[data-area-select]');
        var shippingEl = document.getElementById('shipping-preview');
        var totalEl = document.getElementById('total-preview');
        var deliveryInputs = document.querySelectorAll('[data-method]');
        var deliveryBlocks = document.querySelectorAll('[data-delivery-only]');
        var addressSelect = document.getElementById('address_id');
        var nameInput = document.getElementById('recipient_name');
        var phoneInput = document.getElementById('recipient_phone');
        var lineInput = document.getElementById('delivery_address');
        var areaField = document.getElementById('delivery_area_id');

        function money(n) {
            return 'Rp ' + Math.round(n).toLocaleString('id-ID');
        }

        function currentMethod() {
            var checked = document.querySelector('[data-method]:checked');
            return checked ? checked.value : 'delivery';
        }

        function refresh() {
            var pickup = currentMethod() === 'pickup';
            deliveryBlocks.forEach(function (block) { block.style.display = pickup ? 'none' : ''; });
            var shipping = 0;
            if (!pickup && areaSelect) {
                var opt = areaSelect.options[areaSelect.selectedIndex];
                if (opt && opt.dataset.cost) shipping = parseFloat(opt.dataset.cost) || 0;
            }
            if (shippingEl) shippingEl.textContent = money(shipping);
            if (totalEl) totalEl.textContent = money(subtotal + shipping);
        }

        deliveryInputs.forEach(function (input) { input.addEventListener('change', refresh); });
        if (areaSelect) areaSelect.addEventListener('change', refresh);
        if (addressSelect) {
            addressSelect.addEventListener('change', function () {
                var opt = addressSelect.options[addressSelect.selectedIndex];
                if (!opt || !opt.value) return;
                if (nameInput && opt.dataset.name) nameInput.value = opt.dataset.name;
                if (phoneInput && opt.dataset.phone) phoneInput.value = opt.dataset.phone;
                if (lineInput && opt.dataset.line) lineInput.value = opt.dataset.line;
                if (areaField && opt.dataset.area) {
                    areaField.value = opt.dataset.area;
                    refresh();
                }
            });
        }
        refresh();
    })();
</script>
@endpush
