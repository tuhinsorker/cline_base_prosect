{{-- <x-textarea name="address" :label="__('Address')" rows="4" :value="$app->address" /> --}}
@props(['name', 'label' => null, 'value' => null, 'hint' => null, 'id' => null, 'rows' => 4, 'required' => false])
@php
    $id = $id ?? $name;
    $key = str_replace(['[', ']'], ['.', ''], $name);
@endphp
<div {{ $attributes->only('class') }}>
    @if ($label)
        <label for="{{ $id }}" class="form-label">{{ $label }}@if ($required)<span class="text-red-500"> *</span>@endif</label>
    @endif
    <textarea name="{{ $name }}" id="{{ $id }}" rows="{{ $rows }}" @required($required) {{ $attributes->except('class')->class(['form-textarea', 'is-invalid' => $errors->has($key)]) }}>{{ old($key, $value) }}</textarea>
    @if ($hint)<span class="form-hint">{{ $hint }}</span>@endif
    <span class="form-error error_{{ $id }}">{{ $errors->first($key) }}</span>
</div>
