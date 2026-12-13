{{--
    <x-select name="role_id" :label="__('Role')" :options="$roles->pluck('name', 'id')" :selected="$user->role_id" placeholder="Choose..." required />
    Or give the <option>s in the slot. multiple: name="ids[]" multiple and :selected="[1, 2]".
--}}
@props(['name', 'label' => null, 'options' => [], 'selected' => null, 'placeholder' => null, 'hint' => null, 'id' => null, 'required' => false])
@php
    $id = $id ?? str_replace(['[', ']'], ['_', ''], $name);
    $key = str_replace(['[]', '[', ']'], ['', '.', ''], $name);
    $current = old($key, $selected);
    $isSelected = fn ($value) => is_array($current) ? in_array((string) $value, array_map('strval', $current), true) : (string) $current === (string) $value;
@endphp
<div {{ $attributes->only('class') }}>
    @if ($label)
        <label for="{{ $id }}" class="form-label">{{ $label }}@if ($required)<span class="text-red-500"> *</span>@endif</label>
    @endif
    <select name="{{ $name }}" id="{{ $id }}" @required($required) {{ $attributes->except('class')->class(['form-select', 'is-invalid' => $errors->has($key)]) }}>
        @if ($placeholder)<option value="">{{ $placeholder }}</option>@endif
        @foreach ($options as $value => $text)
            <option value="{{ $value }}" @selected($isSelected($value))>{{ $text }}</option>
        @endforeach
        {{ $slot }}
    </select>
    @if ($hint)<span class="form-hint">{{ $hint }}</span>@endif
    <span class="form-error error_{{ $id }}">{{ $errors->first($key) }}</span>
</div>
