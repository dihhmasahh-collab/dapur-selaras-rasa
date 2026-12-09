@extends('layouts.admin')

@section('title', 'Testimoni')
@section('breadcrumb', 'Marketing')
@section('page_title', 'Testimoni')

@section('content')
    <div class="page-head">
        <div>
            <p style="margin:0">Testimoni yang dipublikasikan akan tampil di halaman utama.</p>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header"><h2>Tambah Testimoni</h2></div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.testimonials.store') }}" novalidate>
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label for="new-name">Nama pelanggan <span class="req">*</span></label>
                        <input id="new-name" type="text" name="name" value="{{ old('name') }}" class="input @error('name') is-invalid @enderror" required maxlength="100">
                        @error('name')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="new-rating">Rating</label>
                        <select id="new-rating" name="rating" class="select @error('rating') is-invalid @enderror">
                            @for ($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}" @selected((string) old('rating', 5) === (string) $i)>{{ $i }} bintang</option>
                            @endfor
                        </select>
                        @error('rating')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="form-group">
                    <label for="new-content">Isi testimoni <span class="req">*</span></label>
                    <textarea id="new-content" name="content" class="textarea @error('content') is-invalid @enderror" rows="3" required maxlength="1000">{{ old('content') }}</textarea>
                    @error('content')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div class="flex-between gap-sm flex-wrap">
                    <label class="checkbox"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', true))> Publikasikan</label>
                    <button type="submit" class="btn btn-primary">+ Tambah Testimoni</button>
                </div>
            </form>
        </div>
    </div>

    @if ($testimonials->isEmpty())
        <x-empty-state title="Belum ada testimoni" text="Tambahkan testimoni pelanggan untuk membangun kepercayaan." icon="💬" />
    @else
        <div class="stack">
            @foreach ($testimonials as $testimonial)
                <div class="card">
                    <div class="card-body">
                        <div class="flex-between gap-sm flex-wrap mb-1">
                            <div class="flex-center gap-sm">
                                <span class="avatar">{{ initials($testimonial->name) }}</span>
                                <strong>{{ $testimonial->name }}</strong>
                            </div>
                            <div class="flex-center gap-sm">
                                <x-stars :rating="$testimonial->rating ?? 0" />
                                <span class="badge {{ $testimonial->is_published ? 'badge-success' : 'badge-neutral' }}">{{ $testimonial->is_published ? 'Terbit' : 'Draft' }}</span>
                            </div>
                        </div>
                        <p class="text-sm" style="margin:.4rem 0 0">{{ $testimonial->content }}</p>

                        <details class="mt-2">
                            <summary class="btn btn-outline btn-sm" style="cursor:pointer">Ubah Testimoni</summary>
                            <form method="POST" action="{{ route('admin.testimonials.update', $testimonial) }}" class="mt-2" novalidate>
                                @csrf
                                @method('PUT')
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Nama <span class="req">*</span></label>
                                        <input type="text" name="name" value="{{ $testimonial->name }}" class="input" required maxlength="100">
                                    </div>
                                    <div class="form-group">
                                        <label>Rating</label>
                                        <select name="rating" class="select">
                                            @for ($i = 5; $i >= 1; $i--)
                                                <option value="{{ $i }}" @selected((int) $testimonial->rating === $i)>{{ $i }} bintang</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Isi testimoni <span class="req">*</span></label>
                                    <textarea name="content" class="textarea" rows="3" required maxlength="1000">{{ $testimonial->content }}</textarea>
                                </div>
                                <div class="flex-between gap-sm flex-wrap">
                                    <label class="checkbox"><input type="checkbox" name="is_published" value="1" @checked($testimonial->is_published)> Publikasikan</label>
                                    <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                                </div>
                            </form>
                        </details>
                    </div>
                    <div class="card-footer flex-between">
                        <span class="text-xs text-muted">{{ $testimonial->created_at?->format('d M Y') }}</span>
                        <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" data-confirm="Hapus testimoni ini?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-ghost btn-xs" style="color:var(--danger)">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
        {{ $testimonials->links('partials.pagination') }}
    @endif
@endsection
