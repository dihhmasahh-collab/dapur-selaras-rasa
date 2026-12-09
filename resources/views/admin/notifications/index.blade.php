@extends('layouts.admin')

@section('title', 'Notifikasi')
@section('breadcrumb', 'Sistem')
@section('page_title', 'Notifikasi')

@section('content')
    <div class="page-head">
        <div>
            <p style="margin:0">Notifikasi internal admin dan pengumuman untuk pelanggan.</p>
        </div>
        <form method="POST" action="{{ route('admin.notifications.read-all') }}">
            @csrf
            <button type="submit" class="btn btn-outline btn-sm">Tandai Semua Dibaca</button>
        </form>
    </div>

    <div class="grid" style="grid-template-columns:1.5fr .9fr;align-items:start;gap:1.25rem">
        <div class="card">
            <div class="card-header"><h2>Kotak Masuk</h2></div>
            @if ($notifications->isEmpty())
                <x-empty-state title="Tidak ada notifikasi" text="Notifikasi baru akan tampil di sini." icon="🔔" />
            @else
                <div>
                    @foreach ($notifications as $notification)
                        <div class="notif {{ $notification->read_at === null ? 'is-unread' : '' }}">
                            <div class="notif-ico">
                                {{ $notification->type === 'order' ? '🧾' : ($notification->type === 'custom_order' ? '🎨' : ($notification->type === 'broadcast' ? '📣' : '🔔')) }}
                            </div>
                            <div style="flex:1;min-width:0">
                                <div class="flex-between gap-sm flex-wrap">
                                    <strong>{{ $notification->title }}</strong>
                                    <time>{{ $notification->created_at?->diffForHumans() }}</time>
                                </div>
                                <p>{{ $notification->message }}</p>
                                <div class="flex-center gap-sm mt-1">
                                    @if ($notification->read_at === null)
                                        <span class="badge badge-brand">Baru</span>
                                    @endif
                                    <form method="POST" action="{{ route('admin.notifications.read', $notification) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-ghost btn-xs">
                                            {{ $notification->data['order_id'] ?? $notification->data['custom_order_id'] ?? false ? 'Buka' : 'Tandai Dibaca' }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="card-body">
                    {{ $notifications->links('partials.pagination') }}
                </div>
            @endif
        </div>

        <div class="card">
            <div class="card-header"><h2>Kirim Pengumuman</h2></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.notifications.broadcast') }}" data-confirm="Kirim pengumuman ini?" novalidate>
                    @csrf
                    <div class="form-group">
                        <label for="broadcast-title">Judul <span class="req">*</span></label>
                        <input id="broadcast-title" type="text" name="title" value="{{ old('title') }}" class="input @error('title') is-invalid @enderror" required maxlength="150">
                        @error('title')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="broadcast-message">Pesan <span class="req">*</span></label>
                        <textarea id="broadcast-message" name="message" class="textarea @error('message') is-invalid @enderror" rows="4" required maxlength="2000">{{ old('message') }}</textarea>
                        @error('message')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="broadcast-audience">Penerima <span class="req">*</span></label>
                        <select id="broadcast-audience" name="audience" class="select @error('audience') is-invalid @enderror" required>
                            <option value="customers" @selected(old('audience', 'customers') === 'customers')>Semua pelanggan</option>
                            <option value="admins" @selected(old('audience') === 'admins')>Semua admin</option>
                            <option value="all" @selected(old('audience') === 'all')>Semua pengguna aktif</option>
                        </select>
                        @error('audience')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Kirim Pengumuman</button>
                </form>
            </div>
        </div>
    </div>
@endsection
