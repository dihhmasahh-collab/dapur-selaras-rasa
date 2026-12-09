@props(['status' => null])
<span class="badge badge-{{ status_tone($status) }}">{{ status_label($status) }}</span>
