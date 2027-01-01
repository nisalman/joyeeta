@props(['name', 'label', 'type' => 'text', 'value' => null, 'options' => null, 'placeholder' => null, 'hint' => null, 'prefix' => null, 'required' => true])
@php($current = old($name, $value))
<div class="{{ $attributes->get('col', 'col-md-6') }}">
    <label for="{{ $name }}" class="form-label">{{ $label }}@unless($required) <span class="text-body-secondary fw-normal">(optional)</span>@endunless</label>
    @php($control = $attributes->except('col')->merge(['id' => $name, 'name' => $name, 'required' => $required]))
    @if($options !== null)
        <select {{ $control->class(['form-select', 'is-invalid' => $errors->has($name)]) }}>
            <option value="">{{ $placeholder ?? 'Select' }}</option>
            @foreach($options as $key => $text)
                <option value="{{ $key }}" @selected((string) $current === (string) $key)>{{ $text }}</option>
            @endforeach
        </select>
    @elseif($type === 'textarea')
        <textarea rows="3" placeholder="{{ $placeholder }}" {{ $control->class(['form-control', 'is-invalid' => $errors->has($name)]) }}>{{ $current }}</textarea>
    @else
        @if($prefix)<div class="input-group has-validation"><span class="input-group-text">{{ $prefix }}</span>@endif
        <input type="{{ $type }}" placeholder="{{ $placeholder }}" @if($type !== 'password' && $type !== 'file') value="{{ $current }}" @endif
               {{ $control->class(['form-control', 'is-invalid' => $errors->has($name)]) }}>
    @endif
    @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
    @if($prefix && $options === null && $type !== 'textarea')</div>@endif
    @if($hint)<div class="form-text">{{ $hint }}</div>@endif
    {{ $slot }}
</div>
