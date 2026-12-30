@extends('layouts.auth')

@section('title', 'Lupa Password')

@section('content')
    <h2>Lupa password</h2>
    <p class="text-muted">Masukkan email akun Anda. Kami akan mengirimkan tautan untuk membuat password baru.</p>

    <form method="POST" action="{{ route('password.email') }}" class="mt-3" novalidate>
        @csrf

        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="input @error('email') is-invalid @enderror" placeholder="nama@email.com" required autofocus autocomplete="email">
            @error('email')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn btn-primary btn-block btn-lg">Kirim tautan reset password</button>
    </form>

    <p class="auth-switch">
        Ingat password? <a href="{{ route('login') }}" class="font-semibold">Kembali masuk</a>
    </p>
    <p class="auth-switch" style="margin-top:.25rem">
        Admin? <a href="{{ route('admin.login') }}" class="font-semibold">Masuk lewat halaman admin</a>
    </p>
@endsection
