@extends('layouts.auth')

@section('title', 'Atur Ulang Password')

@section('content')
    <h2>Atur ulang password</h2>
    <p class="text-muted">Buat password baru untuk akun {{ $email ?: 'Anda' }}.</p>

    <form method="POST" action="{{ route('password.update') }}" class="mt-3" novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $email) }}" class="input @error('email') is-invalid @enderror" placeholder="nama@email.com" required autocomplete="email">
            @error('email')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="password">Password baru</label>
            <div style="position:relative">
                <input id="password" type="password" name="password" class="input @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter, huruf dan angka" required autocomplete="new-password" style="padding-right:5rem">
                <button type="button" class="btn btn-ghost btn-xs" data-password-toggle="#password" style="position:absolute;right:.35rem;top:50%;transform:translateY(-50%)">Lihat</button>
            </div>
            @error('password')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Konfirmasi password baru</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="input" placeholder="Ulangi password baru" required autocomplete="new-password">
        </div>

        <button type="submit" class="btn btn-primary btn-block btn-lg">Simpan password baru</button>
    </form>

    <p class="auth-switch">
        Tautan kedaluwarsa? <a href="{{ route('password.request') }}" class="font-semibold">Ajukan tautan baru</a>
    </p>
@endsection
