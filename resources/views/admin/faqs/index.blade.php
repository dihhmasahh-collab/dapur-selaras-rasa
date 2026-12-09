@extends('layouts.admin')

@section('title', 'FAQ')
@section('breadcrumb', 'Marketing')
@section('page_title', 'FAQ')

@section('content')
    <div class="page-head">
        <div>
            <p style="margin:0">Pertanyaan yang sering diajukan akan tampil di halaman bantuan.</p>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header"><h2>Tambah FAQ</h2></div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.faqs.store') }}" novalidate>
                @csrf
                <div class="form-group">
                    <label for="new-question">Pertanyaan <span class="req">*</span></label>
                    <input id="new-question" type="text" name="question" value="{{ old('question') }}" class="input @error('question') is-invalid @enderror" required maxlength="500">
                    @error('question')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="new-answer">Jawaban <span class="req">*</span></label>
                    <textarea id="new-answer" name="answer" class="textarea @error('answer') is-invalid @enderror" rows="3" required maxlength="3000">{{ old('answer') }}</textarea>
                    @error('answer')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="new-sort">Urutan</label>
                        <input id="new-sort" type="number" name="sort_order" value="{{ old('sort_order', 0) }}" class="input @error('sort_order') is-invalid @enderror" min="0" max="1000">
                        @error('sort_order')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group" style="display:flex;align-items:flex-end">
                        <label class="checkbox"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', true))> Publikasikan</label>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">+ Tambah FAQ</button>
            </form>
        </div>
    </div>

    @if ($faqs->isEmpty())
        <x-empty-state title="Belum ada FAQ" text="Tambahkan pertanyaan umum untuk membantu pelanggan." icon="❓" />
    @else
        <div class="stack">
            @foreach ($faqs as $faq)
                <div class="card">
                    <div class="card-body">
                        <div class="flex-between gap-sm flex-wrap mb-1">
                            <strong>{{ $faq->sort_order }}. {{ $faq->question }}</strong>
                            <span class="badge {{ $faq->is_published ? 'badge-success' : 'badge-neutral' }}">{{ $faq->is_published ? 'Terbit' : 'Draft' }}</span>
                        </div>
                        <p class="text-sm text-muted" style="margin:.3rem 0 0;white-space:pre-line">{{ $faq->answer }}</p>

                        <details class="mt-2">
                            <summary class="btn btn-outline btn-sm" style="cursor:pointer">Ubah FAQ</summary>
                            <form method="POST" action="{{ route('admin.faqs.update', $faq) }}" class="mt-2" novalidate>
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label>Pertanyaan <span class="req">*</span></label>
                                    <input type="text" name="question" value="{{ $faq->question }}" class="input" required maxlength="500">
                                </div>
                                <div class="form-group">
                                    <label>Jawaban <span class="req">*</span></label>
                                    <textarea name="answer" class="textarea" rows="3" required maxlength="3000">{{ $faq->answer }}</textarea>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Urutan</label>
                                        <input type="number" name="sort_order" value="{{ $faq->sort_order }}" class="input" min="0" max="1000">
                                    </div>
                                    <div class="form-group" style="display:flex;align-items:flex-end">
                                        <label class="checkbox"><input type="checkbox" name="is_published" value="1" @checked($faq->is_published)> Publikasikan</label>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                            </form>
                        </details>
                    </div>
                    <div class="card-footer" style="text-align:right">
                        <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" data-confirm="Hapus FAQ ini?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-ghost btn-xs" style="color:var(--danger)">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
        {{ $faqs->links('partials.pagination') }}
    @endif
@endsection
