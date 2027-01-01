@props(['icon' => 'ri-inbox-line', 'title'])
<div class="empty">
    <i class="{{ $icon }}"></i>
    <p class="fw-semibold mb-1">{{ $title }}</p>
    <div class="text-body-secondary">{{ $slot }}</div>
</div>
