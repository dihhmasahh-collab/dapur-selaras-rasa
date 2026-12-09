@props(['rating' => 5, 'count' => null])
@php($rating = (int) round((float) $rating))
<span class="stars" aria-label="Rating {{ $rating }} dari 5">
    @for ($i = 1; $i <= 5; $i++)
        <span class="{{ $i <= $rating ? '' : 'off' }}">★</span>
    @endfor
</span>
@if ($count !== null)
    <span class="text-muted text-xs">({{ $count }})</span>
@endif
