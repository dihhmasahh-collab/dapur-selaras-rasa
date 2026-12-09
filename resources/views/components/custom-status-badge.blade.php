@props(['status' => null])
<span class="badge badge-{{ custom_order_status_tone($status) }}">{{ custom_order_status_label($status) }}</span>
