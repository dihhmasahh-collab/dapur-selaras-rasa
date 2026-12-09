@extends('layouts.admin')

@section('title', 'Pelanggan')
@section('breadcrumb', 'Pelanggan')
@section('page_title', 'Pelanggan')

@section('content')
    <form method="GET" action="{{ route('admin.customers.index') }}" class="toolbar">
        <input type="search" name="q" value="{{ request('q') }}" class="input" placeholder="Cari nama, email, atau telepon...">
        <button type="submit" class="btn btn-outline btn-sm">Cari</button>
        @if (request('q'))
            <a href="{{ route('admin.customers.index') }}" class="btn btn-ghost btn-sm">Reset</a>
        @endif
        <span class="text-sm text-muted" style="margin-left:auto">{{ $customers->total() }} pelanggan</span>
    </form>

    @if ($customers->isEmpty())
        <x-empty-state title="Belum ada pelanggan" text="Pelanggan terdaftar akan tampil di sini." icon="👥" />
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Pelanggan</th>
                        <th>Kontak</th>
                        <th class="center">Pesanan</th>
                        <th class="center">Status</th>
                        <th>Terdaftar</th>
                        <th class="right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($customers as $user)
                        <tr>
                            <td>
                                <div class="flex-center gap-sm">
                                    <span class="avatar">{{ initials($user->name) }}</span>
                                    <div style="min-width:0">
                                        <strong>{{ $user->name }}</strong>
                                        <div class="text-xs text-muted">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-sm">{{ $user->phone ?: '-' }}</td>
                            <td class="center">{{ $user->orders_count }}</td>
                            <td class="center">
                                @if ($user->is_active)
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-neutral">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-sm">{{ $user->created_at?->format('d M Y') }}</td>
                            <td class="right">
                                @if ($user->customer)
                                    <a href="{{ route('admin.customers.show', $user->customer) }}" class="btn btn-outline btn-xs">Detail</a>
                                @else
                                    <span class="text-xs text-muted">Profil belum ada</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $customers->links('partials.pagination') }}
    @endif
@endsection
