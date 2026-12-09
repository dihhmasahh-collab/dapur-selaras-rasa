@extends('layouts.customer')

@section('title', 'Custom Order')
@section('breadcrumb', 'Layanan')
@section('page_title', 'Custom Order')

@section('content')
    <div class="page-head">
        <div>
            <p style="margin:0">Ajukan kebutuhan khusus untuk acara Anda dan terima penawaran dari kami.</p>
        </div>
        <a href="{{ route('customer.custom-orders.create') }}" class="btn btn-primary">+ Custom Order Baru</a>
    </div>

    @if ($customOrders->isEmpty())
        <x-empty-state title="Belum ada custom order" text="Ceritakan konsep acara Anda, kami siap membantu." icon="🎨">
            <a href="{{ route('customer.custom-orders.create') }}" class="btn btn-primary btn-sm">Ajukan Sekarang</a>
        </x-empty-state>
    @else
        <div class="stack">
            @foreach ($customOrders as $custom)
                <div class="card">
                    <div class="card-header">
                        <div>
                            <strong>{{ $custom->event_type }}</strong>
                            <div class="text-xs text-muted">{{ $custom->product_type }} • {{ $custom->quantity }} unit • {{ $custom->files_count }} lampiran</div>
                        </div>
                        <x-custom-status-badge :status="$custom->status" />
                    </div>
                    <div class="card-body" style="display:flex;justify-content:space-between;gap:1rem;flex-wrap:wrap;align-items:center">
                        <div class="text-sm">
                            <div><span class="text-muted">Tanggal acara:</span> <strong>{{ $custom->event_date?->format('d M Y') ?? 'Menyusul' }}</strong></div>
                            <div><span class="text-muted">Diajukan:</span> {{ $custom->created_at?->format('d M Y') }}</div>
                            @if ($custom->offer_price)
                                <div><span class="text-muted">Penawaran:</span> <strong style="color:var(--brand-700)">{{ rupiah($custom->offer_price) }}</strong></div>
                            @endif
                        </div>
                        <a href="{{ route('customer.custom-orders.show', $custom) }}" class="btn btn-outline btn-sm">Lihat Detail</a>
                    </div>
                </div>
            @endforeach
        </div>
        {{ $customOrders->links() }}
    @endif
@endsection
