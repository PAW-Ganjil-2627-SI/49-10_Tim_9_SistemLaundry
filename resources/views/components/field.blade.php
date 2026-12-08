@props(['name', 'label', 'type' => 'text', 'value' => null, 'help' => null, 'required' => true, 'options' => []])
@php
    $control = $attributes->merge([
        'id' => $name,
        'name' => $name,
        'required' => $required,
        'aria-invalid' => $errors->has($name) ? 'true' : null,
        'aria-describedby' => $errors->has($name) ? "$name-error" : ($help ? "$name-help" : null),
    ]);
@endphp
<div class="field">
    <label for="{{ $name }}">{{ $label }}</label>
    @if ($type === 'textarea')
        <textarea rows="3" {{ $control }}>{{ old($name, $value) }}</textarea>
    @elseif ($type === 'select')
        @php($selectedOption = old($name, $value))
        <select {{ $control }}>
            <option value="" @disabled($required) @selected(! is_string($selectedOption) || ! isset($options[$selectedOption]))>
                Pilih {{ Str::lower($label) }}
            </option>
            @foreach ($options as $key => $caption)
                <option value="{{ $key }}" @selected($selectedOption === $key)>{{ $caption }}</option>
            @endforeach
        </select>
    @else
        <input type="{{ $type }}" @unless($type === 'password') value="{{ old($name, $value) }}" @endunless {{ $control }}>
    @endif
    @if ($help)
        <span class="field-help" id="{{ $name }}-help">{{ $help }}</span>
    @endif
    @error($name)
        <span class="field-error" id="{{ $name }}-error">{{ $message }}</span>
    @enderror
</div>
