@extends('layouts.customer')

@section('title', 'Notifikasi')
@section('breadcrumb', 'Akun')
@section('page_title', 'Notifikasi')

@section('content')
    <div class="page-head">
        <div><p style="margin:0">Pemberitahuan tentang pesanan, pembayaran, dan penawaran Anda.</p></div>
        <form method="POST" action="{{ route('customer.notifications.read-all') }}">
            @csrf
            <button type="submit" class="btn btn-outline btn-sm">Tandai Semua Dibaca</button>
        </form>
    </div>

    @if ($notifications->isEmpty())
        <x-empty-state title="Belum ada notifikasi" text="Notifikasi baru akan muncul di sini." icon="🔔" />
    @else
        <div class="card">
            @foreach ($notifications as $notification)
                <div class="notif {{ $notification->read_at ? '' : 'is-unread' }}">
                    <span class="notif-ico">🔔</span>
                    <div style="flex:1;min-width:0">
                        <div class="flex-between gap">
                            <strong>{{ $notification->title }}</strong>
                            <time>{{ $notification->created_at?->diffForHumans() }}</time>
                        </div>
                        <p>{{ $notification->message }}</p>
                    </div>
                    @if (! $notification->read_at)
                        <form method="POST" action="{{ route('customer.notifications.read', $notification) }}">
                            @csrf
                            <button type="submit" class="btn btn-ghost btn-xs">Buka</button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
        {{ $notifications->links() }}
    @endif
@endsection
