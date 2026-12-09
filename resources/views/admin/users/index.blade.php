@extends('layouts.admin')

@section('title', 'Pengguna')
@section('breadcrumb', 'Pelanggan')
@section('page_title', 'Pengguna')

@section('content')
    <div class="page-head">
        <div>
            <p style="margin:0">Kelola akun admin dan pelanggan. Akun yang pernah bertransaksi akan dinonaktifkan, bukan dihapus permanen.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.users.index') }}" class="toolbar">
        <input type="search" name="q" value="{{ request('q') }}" class="input" placeholder="Cari nama atau email...">
        <select name="role" class="select" data-autosubmit>
            <option value="">Semua role</option>
            <option value="admin" @selected(request('role') === 'admin')>Admin</option>
            <option value="customer" @selected(request('role') === 'customer')>Pelanggan</option>
        </select>
        <button type="submit" class="btn btn-outline btn-sm">Terapkan</button>
        @if (request()->hasAny(['q', 'role']))
            <a href="{{ route('admin.users.index') }}" class="btn btn-ghost btn-sm">Reset</a>
        @endif
        <span class="text-sm text-muted" style="margin-left:auto">{{ $users->total() }} pengguna</span>
    </form>

    <div class="card mb-3">
        <div class="card-header"><h2>Tambah Pengguna</h2></div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.users.store') }}" novalidate>
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label for="new-name">Nama <span class="req">*</span></label>
                        <input id="new-name" type="text" name="name" value="{{ old('name') }}" class="input @error('name') is-invalid @enderror" required maxlength="100">
                        @error('name')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="new-email">Email <span class="req">*</span></label>
                        <input id="new-email" type="email" name="email" value="{{ old('email') }}" class="input @error('email') is-invalid @enderror" required maxlength="150">
                        @error('email')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="new-phone">Telepon</label>
                        <input id="new-phone" type="text" name="phone" value="{{ old('phone') }}" class="input @error('phone') is-invalid @enderror" maxlength="20">
                        @error('phone')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="new-role">Role <span class="req">*</span></label>
                        <select id="new-role" name="role" class="select @error('role') is-invalid @enderror" required>
                            <option value="customer" @selected(old('role') === 'customer')>Pelanggan</option>
                            <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                        </select>
                        @error('role')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="new-password">Kata sandi <span class="req">*</span></label>
                        <input id="new-password" type="password" name="password" class="input @error('password') is-invalid @enderror" required autocomplete="new-password">
                        @error('password')<div class="error-text">{{ $message }}</div>@enderror
                        <div class="hint">Minimal 8 karakter, kombinasi huruf dan angka.</div>
                    </div>
                    <div class="form-group">
                        <label for="new-password-confirm">Ulangi kata sandi <span class="req">*</span></label>
                        <input id="new-password-confirm" type="password" name="password_confirmation" class="input" required autocomplete="new-password">
                    </div>
                </div>
                <div class="flex-between gap-sm flex-wrap">
                    <label class="checkbox"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))> Akun aktif</label>
                    <button type="submit" class="btn btn-primary">+ Tambah Pengguna</button>
                </div>
            </form>
        </div>
    </div>

    @if ($users->isEmpty())
        <x-empty-state title="Tidak ada pengguna" text="Belum ada pengguna yang cocok dengan filter." icon="🪪" />
    @else
        <div class="stack">
            @foreach ($users as $user)
                <div class="card">
                    <div class="card-body">
                        <div class="flex-between gap-sm flex-wrap">
                            <div class="flex-center gap-sm">
                                <span class="avatar">{{ initials($user->name) }}</span>
                                <div>
                                    <strong>{{ $user->name }}</strong>
                                    <div class="text-xs text-muted">{{ $user->email }}{{ $user->phone ? ' • ' . $user->phone : '' }}</div>
                                </div>
                            </div>
                            <div class="flex-center gap-sm">
                                <span class="badge {{ $user->role === 'admin' ? 'badge-brand' : 'badge-info' }}">{{ role_label($user->role) }}</span>
                                <span class="badge {{ $user->is_active ? 'badge-success' : 'badge-neutral' }}">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                            </div>
                        </div>

                        <details class="mt-2">
                            <summary class="btn btn-outline btn-sm" style="cursor:pointer">Ubah Pengguna</summary>
                            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="mt-2" novalidate>
                                @csrf
                                @method('PUT')
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Nama <span class="req">*</span></label>
                                        <input type="text" name="name" value="{{ $user->name }}" class="input" required maxlength="100">
                                    </div>
                                    <div class="form-group">
                                        <label>Email <span class="req">*</span></label>
                                        <input type="email" name="email" value="{{ $user->email }}" class="input" required maxlength="150">
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Telepon</label>
                                        <input type="text" name="phone" value="{{ $user->phone }}" class="input" maxlength="20">
                                    </div>
                                    <div class="form-group">
                                        <label>Role <span class="req">*</span></label>
                                        <select name="role" class="select" required @disabled((int) $user->id === (int) auth()->id())>
                                            <option value="customer" @selected($user->role === 'customer')>Pelanggan</option>
                                            <option value="admin" @selected($user->role === 'admin')>Admin</option>
                                        </select>
                                        @if ((int) $user->id === (int) auth()->id())
                                            <input type="hidden" name="role" value="{{ $user->role }}">
                                            <div class="hint">Role akun sendiri tidak dapat diubah.</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Kata sandi baru (opsional)</label>
                                        <input type="password" name="password" class="input" autocomplete="new-password">
                                        <div class="hint">Biarkan kosong jika tidak ingin mengubah.</div>
                                    </div>
                                    <div class="form-group">
                                        <label>Ulangi kata sandi baru</label>
                                        <input type="password" name="password_confirmation" class="input" autocomplete="new-password">
                                    </div>
                                </div>
                                <div class="flex-between gap-sm flex-wrap">
                                    <label class="checkbox"><input type="checkbox" name="is_active" value="1" @checked($user->is_active)> Akun aktif</label>
                                    <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                                </div>
                            </form>
                        </details>
                    </div>
                    <div class="card-footer flex-between">
                        <span class="text-xs text-muted">Terdaftar {{ $user->created_at?->format('d M Y') }}</span>
                        @if ((int) $user->id !== (int) auth()->id())
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" data-confirm="Nonaktifkan akun {{ $user->name }}?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-ghost btn-xs" style="color:var(--danger)">Nonaktifkan</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        {{ $users->links('partials.pagination') }}
    @endif
@endsection
