@props(['tone', 'icon' => null])
<span class="status status-{{ $tone }}">@if($icon)<i class="{{ $icon }}"></i>@endif{{ $slot }}</span>
