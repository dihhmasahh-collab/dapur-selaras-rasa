@extends('layouts.public')

@section('title', 'Galeri — ' . setting('store_name', 'Dapur Selaras Rasa'))
@section('meta_description', 'Galeri foto hidangan dan momen dari Dapur Selaras Rasa.')

@section('content')
    <section class="section-tight" style="background:#fff;border-bottom:1px solid var(--line)">
        <div class="container">
            <span class="eyebrow" style="text-transform:uppercase;letter-spacing:.12em;font-size:.74rem;font-weight:700;color:var(--accent-600)">Galeri</span>
            <h1 style="margin:.2rem 0">Momen &amp; hidangan</h1>
            <p class="text-muted" style="margin:0">Sekilas tentang sajian dan acara yang kami tangani.</p>
        </div>
    </section>

    <section class="section-tight">
        <div class="container">
            <form method="GET" action="{{ route('gallery.index') }}" class="toolbar">
                <select name="category" class="select" data-autosubmit>
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Terapkan</button>
            </form>

            @if ($galleries->isEmpty())
                <x-empty-state title="Belum ada foto" text="Galeri akan segera diperbarui." icon="📷" />
            @else
                <div class="gallery-grid">
                    @foreach ($galleries as $gallery)
                        <figure class="gallery-item" style="margin:0">
                            <img src="{{ asset('storage/' . ltrim($gallery->image_path, '/')) }}" alt="{{ $gallery->title ?? 'Galeri' }}" loading="lazy">
                            @if ($gallery->title || $gallery->category)
                                <figcaption class="cap">
                                    {{ $gallery->title ?: $gallery->category?->name }}
                                </figcaption>
                            @endif
                        </figure>
                    @endforeach
                </div>
                {{ $galleries->links() }}
            @endif
        </div>
    </section>
@endsection
