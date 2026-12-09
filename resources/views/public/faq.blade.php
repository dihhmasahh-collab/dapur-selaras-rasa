@extends('layouts.public')

@section('title', 'FAQ — ' . setting('store_name', 'Dapur Selaras Rasa'))
@section('meta_description', 'Pertanyaan yang sering diajukan tentang pemesanan, pembayaran, dan pengiriman.')

@section('content')
    <section class="section-tight" style="background:#fff;border-bottom:1px solid var(--line)">
        <div class="container">
            <span class="eyebrow" style="text-transform:uppercase;letter-spacing:.12em;font-size:.74rem;font-weight:700;color:var(--accent-600)">Bantuan</span>
            <h1 style="margin:.2rem 0">Pertanyaan yang sering diajukan</h1>
            <p class="text-muted" style="margin:0">Temukan jawaban cepat sebelum memesan.</p>
        </div>
    </section>

    <section class="section-tight">
        <div class="container container-narrow">
            @if ($faqs->isEmpty())
                <x-empty-state title="Belum ada FAQ" text="Silakan hubungi kami jika ada pertanyaan." icon="❓" />
            @else
                @foreach ($faqs as $faq)
                    <details class="card card-pad" style="margin-bottom:.8rem">
                        <summary class="font-semibold" style="cursor:pointer;list-style:none;display:flex;justify-content:space-between;gap:1rem">
                            <span>{{ $faq->question }}</span>
                            <span class="text-muted">+</span>
                        </summary>
                        <p class="text-muted mt-2 mb-0" style="white-space:pre-line">{{ $faq->answer }}</p>
                    </details>
                @endforeach
            @endif

            <div class="card card-pad mt-3" style="background:var(--brand-050);border-color:var(--brand-100)">
                <h3 style="margin-top:0">Masih ada pertanyaan?</h3>
                <p class="text-muted">Tim kami siap membantu Anda memilih menu dan mengatur pesanan.</p>
                <a href="{{ route('contact.index') }}" class="btn btn-primary btn-sm">Hubungi Kami</a>
            </div>
        </div>
    </section>
@endsection
