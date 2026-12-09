@extends('layouts.customer')

@section('title', 'Profil Saya')
@section('breadcrumb', 'Akun')
@section('page_title', 'Profil Saya')

@section('content')
    <div class="content-tight">
        <div class="grid" style="grid-template-columns:1fr 260px;align-items:start;gap:1.25rem">
            <div class="card">
                <div class="card-header"><h2>Informasi Akun</h2></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('customer.profile.update') }}" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Nama lengkap <span class="req">*</span></label>
                                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" class="input @error('name') is-invalid @enderror" required autocomplete="name">
                                @error('name')<div class="error-text">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input id="email" type="email" value="{{ $user->email }}" class="input" readonly disabled>
                                <div class="hint">Email tidak dapat diubah. Hubungi admin jika perlu.</div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone">Nomor telepon</label>
                                <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="input @error('phone') is-invalid @enderror" placeholder="08xxxxxxxxxx" autocomplete="tel">
                                @error('phone')<div class="error-text">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="birth_date">Tanggal lahir</label>
                                <input id="birth_date" type="date" name="birth_date" value="{{ old('birth_date', $customer->birth_date?->format('Y-m-d')) }}" class="input @error('birth_date') is-invalid @enderror" max="{{ now()->subDay()->format('Y-m-d') }}">
                                @error('birth_date')<div class="error-text">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <hr>
                        <h3 style="font-size:1rem">Ubah Password</h3>
                        <p class="text-muted text-sm">Kosongkan jika tidak ingin mengganti password.</p>

                        <div class="form-group">
                            <label for="current_password">Password saat ini</label>
                            <input id="current_password" type="password" name="current_password" class="input @error('current_password') is-invalid @enderror" autocomplete="current-password">
                            @error('current_password')<div class="error-text">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="password">Password baru</label>
                                <input id="password" type="password" name="password" class="input @error('password') is-invalid @enderror" placeholder="Min. 8 karakter" autocomplete="new-password">
                                @error('password')<div class="error-text">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="password_confirmation">Konfirmasi password baru</label>
                                <input id="password_confirmation" type="password" name="password_confirmation" class="input" autocomplete="new-password">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </form>
                </div>
            </div>

            <div class="card card-pad">
                <div class="avatar avatar-lg" style="margin-bottom:.75rem">{{ initials($user->name) }}</div>
                <strong style="display:block">{{ $user->name }}</strong>
                <span class="text-xs text-muted">{{ $user->email }}</span>
                <div class="divider"></div>
                <dl class="dl text-sm">
                    <dt>Bergabung</dt><dd>{{ $user->created_at?->format('d M Y') }}</dd>
                    <dt>Peran</dt><dd>{{ role_label($user->role) }}</dd>
                </dl>
                <a href="{{ route('customer.addresses.index') }}" class="btn btn-outline btn-sm btn-block mt-2">Kelola Alamat</a>
            </div>
        </div>
    </div>
@endsection
