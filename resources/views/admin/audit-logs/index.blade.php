@extends('layouts.admin')

@section('title', 'Audit Log')
@section('breadcrumb', 'Sistem')
@section('page_title', 'Audit Log')

@section('content')
    <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="toolbar">
        <input type="search" name="q" value="{{ request('q') }}" class="input" placeholder="Cari aksi (mis. order.updated)...">
        <select name="user_id" class="select" data-autosubmit>
            <option value="">Semua pengguna</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}" @selected((string) request('user_id') === (string) $user->id)>{{ $user->name }}</option>
            @endforeach
        </select>
        <input type="date" name="from" value="{{ request('from') }}" class="input" title="Dari tanggal">
        <input type="date" name="to" value="{{ request('to') }}" class="input" title="Sampai tanggal">
        <button type="submit" class="btn btn-outline btn-sm">Terapkan</button>
        @if (request()->hasAny(['q', 'user_id', 'from', 'to']))
            <a href="{{ route('admin.audit-logs.index') }}" class="btn btn-ghost btn-sm">Reset</a>
        @endif
        <span class="text-sm text-muted" style="margin-left:auto">{{ $logs->total() }} catatan</span>
    </form>

    @if ($logs->isEmpty())
        <x-empty-state title="Belum ada audit log" text="Aktivitas penting akan tercatat secara otomatis." icon="📋" />
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Pengguna</th>
                        <th>Aksi</th>
                        <th>Objek</th>
                        <th>IP</th>
                        <th class="right">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($logs as $log)
                        <tr>
                            <td class="text-sm nowrap">{{ $log->created_at?->format('d M Y H:i') }}</td>
                            <td class="text-sm">{{ $log->user?->name ?? 'Sistem' }}</td>
                            <td><span class="mono">{{ $log->action }}</span></td>
                            <td class="text-sm">
                                @if ($log->auditable_type)
                                    {{ class_basename($log->auditable_type) }} #{{ $log->auditable_id }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-xs mono">{{ $log->ip_address ?? '-' }}</td>
                            <td class="right">
                                @if ($log->old_values || $log->new_values)
                                    <details style="text-align:left;max-width:360px;margin-left:auto">
                                        <summary class="btn btn-outline btn-xs" style="cursor:pointer">Lihat</summary>
                                        <div class="text-xs mt-1" style="white-space:pre-wrap;word-break:break-word">
                                            @if ($log->old_values)
                                                <div><strong>Sebelum:</strong><br>{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</div>
                                            @endif
                                            @if ($log->new_values)
                                                <div class="mt-1"><strong>Sesudah:</strong><br>{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</div>
                                            @endif
                                        </div>
                                    </details>
                                @else
                                    <span class="text-xs text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $logs->links('partials.pagination') }}
    @endif
@endsection
