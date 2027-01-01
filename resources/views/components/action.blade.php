@props(['url', 'icon', 'label', 'tone' => 'primary', 'method' => 'PATCH', 'confirm' => null, 'text' => false])
<form method="POST" action="{{ $url }}" class="d-inline" @if($confirm) data-confirm="{{ $confirm }}" data-confirm-label="{{ $label }}" data-confirm-tone="{{ $tone }}" @endif>
    @csrf
    @method($method)
    <button type="submit" class="btn btn-sm btn-soft btn-soft-{{ $tone }}" title="{{ $label }}" @unless($text) aria-label="{{ $label }}" @endunless>
        <i class="{{ $icon }}"></i>@if($text) {{ $label }}@endif
    </button>
</form>
