@extends('layouts.customer')

@section('title', 'Alamat Saya')
@section('breadcrumb', 'Akun')
@section('page_title', 'Alamat Saya')

@section('content')
    <div class="page-head">
        <div>
            <p style="margin:0">Simpan alamat pengiriman agar checkout lebih cepat.</p>
        </div>
        <button type="button" class="btn btn-primary" data-dropdown-toggle="#address-create">
            + Tambah Alamat
        </button>
    </div>

    <div class="card mb-3 hidden" id="address-create">
        <div class="card-header"><h2>Tambah Alamat Baru</h2></div>
        <div class="card-body">
            <form method="POST" action="{{ route('customer.addresses.store') }}" novalidate>
                @csrf
                @include('customer.addresses._form', ['address' => null])
                <button type="submit" class="btn btn-primary">Simpan Alamat</button>
            </form>
        </div>
    </div>

    @if ($addresses->isEmpty())
        <x-empty-state title="Belum ada alamat" text="Tambahkan alamat pengiriman pertama Anda." icon="📍" />
    @else
        <div class="grid grid-2">
            @foreach ($addresses as $address)
                <div class="card">
                    <div class="card-header">
                        <div class="flex-center gap-sm">
                            <strong>{{ $address->label ?: 'Alamat' }}</strong>
                            @if ($address->is_default)
                                <span class="badge badge-brand">Utama</span>
                            @endif
                        </div>
                        <div class="btn-group">
                            @unless ($address->is_default)
                                <form method="POST" action="{{ route('customer.addresses.default', $address) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-ghost btn-xs">Jadikan Utama</button>
                                </form>
                            @endunless
                            <form method="POST" action="{{ route('customer.addresses.destroy', $address) }}" data-confirm="Hapus alamat ini?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-ghost btn-xs" style="color:var(--danger)">Hapus</button>
                            </form>
                        </div>
                    </div>
                    <div class="card-body">
                        <strong class="text-sm">{{ $address->recipient_name }}</strong>
                        <div class="text-sm text-muted">{{ $address->phone }}</div>
                        <p class="text-sm" style="margin:.5rem 0 0">{{ $address->address_line }}</p>
                        <div class="text-xs text-muted">
                            {{ $address->deliveryArea?->name ?? 'Area belum dipilih' }}
                            @if ($address->postal_code) • {{ $address->postal_code }} @endif
                        </div>

                        <details style="margin-top:.8rem">
                            <summary class="text-sm font-semibold" style="cursor:pointer;color:var(--brand-700)">Ubah alamat</summary>
                            <form method="POST" action="{{ route('customer.addresses.update', $address) }}" class="mt-2" novalidate>
                                @csrf
                                @method('PUT')
                                @include('customer.addresses._form', ['address' => $address])
                                <button type="submit" class="btn btn-primary btn-sm">Perbarui</button>
                            </form>
                        </details>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-dropdown-toggle="#address-create"]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var el = document.getElementById('address-create');
            if (el) el.classList.toggle('hidden');
        });
    });
</script>
@endpush
