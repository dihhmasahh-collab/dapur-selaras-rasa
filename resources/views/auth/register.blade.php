@extends('layouts.auth')

@section('title', 'Daftar')

@section('content')
    <h2>Buat akun pelanggan</h2>
    <p class="text-muted">Daftar gratis dan mulai pesan kapan saja. Data Anda aman bersama kami.</p>

    <form method="POST" action="{{ route('register.store') }}" class="mt-3" novalidate>
        @csrf

        <div class="form-group">
            <label for="name">Nama lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" class="input @error('name') is-invalid @enderror" placeholder="Nama Anda" required autofocus autocomplete="name">
            @error('name')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="input @error('email') is-invalid @enderror" placeholder="nama@email.com" required autocomplete="email">
                @error('email')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="phone">Nomor telepon</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone') }}" class="input @error('phone') is-invalid @enderror" placeholder="08xxxxxxxxxx" autocomplete="tel">
                @error('phone')<div class="error-text">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" class="input @error('password') is-invalid @enderror" placeholder="Min. 8 karakter" required autocomplete="new-password">
                @error('password')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="password_confirmation">Konfirmasi password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="input" placeholder="Ulangi password" required autocomplete="new-password">
            </div>
        </div>

        <div class="form-group">
            <label class="checkbox">
                <input type="checkbox" name="terms" value="1" @checked(old('terms')) required>
                <span>Saya menyetujui syarat &amp; ketentuan pemesanan.</span>
            </label>
            @error('terms')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn btn-primary btn-block btn-lg">Daftar</button>
    </form>

    <p class="auth-switch">
        Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold">Masuk</a>
    </p>
@endsection
