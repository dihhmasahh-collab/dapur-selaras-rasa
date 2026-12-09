@extends('layouts.public')

@section('title', 'Hubungi Kami — ' . setting('store_name', 'Dapur Selaras Rasa'))
@section('meta_description', 'Hubungi Dapur Selaras Rasa untuk pertanyaan dan pemesanan.')

@section('content')
    <section class="section-tight" style="background:#fff;border-bottom:1px solid var(--line)">
        <div class="container">
            <span class="eyebrow" style="text-transform:uppercase;letter-spacing:.12em;font-size:.74rem;font-weight:700;color:var(--accent-600)">Kontak</span>
            <h1 style="margin:.2rem 0">Mari terhubung</h1>
            <p class="text-muted" style="margin:0">Kami siap membantu merencanakan sajian untuk acara Anda.</p>
        </div>
    </section>

    <section class="section-tight">
        <div class="container">
            <div class="grid" style="grid-template-columns: 1.1fr .9fr; align-items:start; gap:1.5rem">
                <div class="card card-pad">
                    <h2 style="font-size:1.3rem">Informasi kontak</h2>
                    <dl class="dl" style="margin-top:1rem">
                        @if (setting('business_address'))
                            <dt>Alamat</dt><dd>{{ setting('business_address') }}</dd>
                        @endif
                        @if ($whatsapp)
                            <dt>WhatsApp</dt><dd><a href="{{ wa_url($whatsapp) }}" target="_blank" rel="noopener">{{ $whatsapp }}</a></dd>
                        @endif
                        @if ($email)
                            <dt>Email</dt><dd><a href="mailto:{{ $email }}">{{ $email }}</a></dd>
                        @endif
                        @if (setting('operational_hours'))
                            <dt>Jam operasional</dt><dd>{{ setting('operational_hours') }}</dd>
                        @endif
                        @if (setting('instagram_url'))
                            <dt>Instagram</dt><dd><a href="{{ setting('instagram_url') }}" target="_blank" rel="noopener">{{ setting('instagram_url') }}</a></dd>
                        @endif
                    </dl>

                    <div class="btn-group mt-2">
                        @if ($whatsapp)
                            <a href="{{ wa_url($whatsapp, 'Halo, saya ingin bertanya tentang pesanan.') }}" target="_blank" rel="noopener" class="btn btn-primary">Chat WhatsApp</a>
                        @endif
                        @if ($email)
                            <a href="mailto:{{ $email }}" class="btn btn-outline">Kirim Email</a>
                        @endif
                    </div>

                    @if (! $whatsapp && ! $email)
                        <div class="alert alert-info mt-2"><span class="alert-icon">i</span><div>Info kontak sedang diperbarui oleh admin.</div></div>
                    @endif
                </div>

                <div class="card card-pad">
                    <h2 style="font-size:1.3rem">Rekening pembayaran</h2>
                    @if ($banks->isEmpty())
                        <p class="text-muted text-sm">Belum ada rekening aktif. Rekening akan tampil setelah diaktifkan admin.</p>
                    @else
                        <div class="stack" style="margin-top:1rem">
                            @foreach ($banks as $bank)
                                <div style="border:1px solid var(--line);border-radius:10px;padding:.8rem 1rem">
                                    <strong>{{ $bank->bank_name }}</strong>
                                    <div class="mono" style="font-size:1.1rem;margin:.2rem 0">{{ $bank->account_number }}</div>
                                    <span class="text-xs text-muted">a.n. {{ $bank->account_holder }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="divider"></div>
                    <h3 style="font-size:1rem">Butuh menu khusus?</h3>
                    <p class="text-sm text-muted">Ajukan custom order dan kami akan mengirimkan penawaran terbaik.</p>
                    <a href="{{ route('customer.custom-orders.create') }}" class="btn btn-outline btn-sm">Buat Custom Order</a>
                </div>
            </div>
        </div>
    </section>

    @if ($faqs->isNotEmpty())
        <section class="section-tight" style="background:var(--brand-050)">
            <div class="container container-narrow">
                <div class="section-head"><div><h2 style="margin:0">Pertanyaan cepat</h2></div></div>
                @foreach ($faqs as $faq)
                    <details class="card card-pad" style="margin-bottom:.7rem">
                        <summary class="font-semibold" style="cursor:pointer;list-style:none">{{ $faq->question }}</summary>
                        <p class="text-muted mt-1 mb-0">{{ $faq->answer }}</p>
                    </details>
                @endforeach
            </div>
        </section>
    @endif
@endsection
