@extends('layouts.public')

@section('title', 'Kredit Foto — ' . setting('store_name', 'Dapur Selaras Rasa'))
@section('meta_description', 'Atribusi dan lisensi foto contoh yang digunakan di situs Dapur Selaras Rasa.')

@section('content')
    <section class="section-tight" style="background:#fff;border-bottom:1px solid var(--line)">
        <div class="container">
            <span class="eyebrow" style="text-transform:uppercase;letter-spacing:.12em;font-size:.74rem;font-weight:700;color:var(--accent-600)">Kredit</span>
            <h1 style="margin:.2rem 0">Kredit foto</h1>
            <p class="text-muted" style="margin:0">Foto produk di situs ini masih berupa contoh dari Wikimedia Commons. Foto asli produk akan menggantikannya.</p>
        </div>
    </section>

    <section class="section-tight">
        <div class="container">
            <div class="card card-pad">
                <p class="text-muted" style="margin-top:0">
                    Setiap foto digunakan sesuai lisensi Creative Commons dari pemiliknya. Klik judul foto untuk membuka halaman asal di Wikimedia Commons.
                </p>
                <div style="overflow-x:auto">
                    <table class="table" style="width:100%;border-collapse:collapse">
                        <thead>
                            <tr>
                                <th style="text-align:left;padding:.6rem .5rem;border-bottom:1px solid var(--line)">Produk</th>
                                <th style="text-align:left;padding:.6rem .5rem;border-bottom:1px solid var(--line)">Foto</th>
                                <th style="text-align:left;padding:.6rem .5rem;border-bottom:1px solid var(--line)">Pemilik</th>
                                <th style="text-align:left;padding:.6rem .5rem;border-bottom:1px solid var(--line)">Lisensi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($images as $image)
                                <tr>
                                    <td style="padding:.6rem .5rem;border-bottom:1px solid var(--line)">{{ $image['product'] }}</td>
                                    <td style="padding:.6rem .5rem;border-bottom:1px solid var(--line)">
                                        <a href="{{ $image['url'] }}" target="_blank" rel="noopener noreferrer">{{ $image['title'] }}</a>
                                    </td>
                                    <td style="padding:.6rem .5rem;border-bottom:1px solid var(--line)">{{ $image['author'] }}</td>
                                    <td style="padding:.6rem .5rem;border-bottom:1px solid var(--line)">{{ $image['license'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="text-muted" style="margin-bottom:0;font-size:.85rem">
                    Lisensi CC BY dan CC BY-SA mewajibkan pencantuman nama pemilik dan lisensi seperti di atas. Foto diperkecil ukurannya agar ringan diakses; versi modifikasi tetap mengikuti lisensi aslinya.
                </p>
            </div>
        </div>
    </section>
@endsection
