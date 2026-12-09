@extends('layouts.public')

@section('title', 'Testimoni — ' . setting('store_name', 'Dapur Selaras Rasa'))
@section('meta_description', 'Testimoni pelanggan Dapur Selaras Rasa.')

@section('content')
    <section class="section-tight" style="background:#fff;border-bottom:1px solid var(--line)">
        <div class="container">
            <span class="eyebrow" style="text-transform:uppercase;letter-spacing:.12em;font-size:.74rem;font-weight:700;color:var(--accent-600)">Testimoni</span>
            <h1 style="margin:.2rem 0">Cerita pelanggan kami</h1>
            <p class="text-muted" style="margin:0">Pengalaman mereka memesan dan menikmati sajian kami.</p>
        </div>
    </section>

    <section class="section-tight">
        <div class="container">
            @if ($testimonials->isEmpty())
                <x-empty-state title="Belum ada testimoni" text="Testimoni akan tampil di sini setelah dipublikasikan." icon="💬" />
            @else
                <div class="grid grid-3">
                    @foreach ($testimonials as $testimonial)
                        <div class="card card-pad">
                            <x-stars :rating="$testimonial->rating ?? 5" />
                            <p style="margin:.7rem 0 1rem">“{{ $testimonial->content }}”</p>
                            <strong class="text-sm">{{ $testimonial->name }}</strong>
                        </div>
                    @endforeach
                </div>
                {{ $testimonials->links() }}
            @endif
        </div>
    </section>
@endsection
