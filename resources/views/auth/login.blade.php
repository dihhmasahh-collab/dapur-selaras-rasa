@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <h2>Selamat datang kembali</h2>
    <p class="text-muted">Masuk untuk melanjutkan pesanan dan melihat riwayat transaksi Anda.</p>

    <form method="POST" action="{{ route('login.store') }}" class="mt-3" novalidate>
        @csrf

        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="input @error('email') is-invalid @enderror" placeholder="nama@email.com" required autofocus autocomplete="email">
            @error('email')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <div style="position:relative">
                <input id="password" type="password" name="password" class="input @error('password') is-invalid @enderror" placeholder="Masukkan password" required autocomplete="current-password" style="padding-right:5rem">
                <button type="button" class="btn btn-ghost btn-xs" data-password-toggle="#password" style="position:absolute;right:.35rem;top:50%;transform:translateY(-50%)">Lihat</button>
            </div>
            @error('password')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="flex-between" style="margin-bottom:1rem">
            <label class="checkbox">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                Ingat saya
            </label>
            <a href="{{ route('password.request') }}" class="font-semibold" style="font-size:.875rem">Lupa password?</a>
        </div>

        <button type="submit" class="btn btn-primary btn-block btn-lg">Masuk</button>
    </form>

    <p class="auth-switch">
        Belum punya akun? <a href="{{ route('register') }}" class="font-semibold">Daftar sekarang</a>
    </p>
    <p class="auth-switch" style="margin-top:.25rem">
        Pengelola toko? <a href="{{ route('admin.login') }}" class="font-semibold">Masuk sebagai admin</a>
    </p>
@endsection
