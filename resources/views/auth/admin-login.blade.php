@extends('layouts.auth')

@section('title', 'Masuk Admin')

@section('content')
    <span class="badge">Area admin</span>
    <h2 style="margin-top:.75rem">Masuk sebagai admin</h2>
    <p class="text-muted">Halaman ini khusus pengelola {{ setting('store_name', 'Dapur Selaras Rasa') }}. Pelanggan silakan masuk lewat halaman login biasa.</p>

    <form method="POST" action="{{ route('admin.login.store') }}" class="mt-3" novalidate>
        @csrf

        <div class="form-group">
            <label for="email">Email admin</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="input @error('email') is-invalid @enderror" placeholder="admin@dapurselarasrasa.id" required autofocus autocomplete="email">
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

        <button type="submit" class="btn btn-primary btn-block btn-lg">Masuk ke panel admin</button>
    </form>

    <p class="auth-switch">
        Bukan admin? <a href="{{ route('login') }}" class="font-semibold">Masuk sebagai pelanggan</a>
    </p>
@endsection
