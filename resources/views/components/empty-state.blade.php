@props(['title' => 'Belum ada data', 'text' => null, 'icon' => '📭'])
<div class="empty">
    <div class="empty-ico">{{ $icon }}</div>
    <h3>{{ $title }}</h3>
    @if ($text)
        <p>{{ $text }}</p>
    @endif
    @if (! $slot->isEmpty())
        <div class="mt-2">{{ $slot }}</div>
    @endif
</div>
