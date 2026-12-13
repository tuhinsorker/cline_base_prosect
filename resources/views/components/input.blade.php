{{--
    <x-input name="email" type="email" :label="__('Email')" required />
    <x-input name="full_name" :value="$user->full_name" hint="As on the ID card" />
    The value falls back to old(); the error comes from the validation bag. Any other attribute
    (placeholder, autocomplete, x-model, readonly ...) goes on the <input>.
    An element with class "error_<name>" is kept under the field for AJAX forms that fill it in.
--}}
@props(['name', 'label' => null, 'type' => 'text', 'value' => null, 'hint' => null, 'id' => null, 'required' => false])
@php
    $id = $id ?? str_replace(['[', ']'], ['_', ''], $name);
    $key = str_replace(['[', ']'], ['.', ''], $name);
    $hasError = $errors->has($key);
@endphp
<div {{ $attributes->only('class')->merge(['class' => '']) }}>
    @if ($label)
        <label for="{{ $id }}" class="form-label">{{ $label }}@if ($required)<span class="text-red-500"> *</span>@endif</label>
    @endif
    @if ($type === 'password')
        <div class="relative" x-data="{ show: false }">
            <input :type="show ? 'text' : 'password'" name="{{ $name }}" id="{{ $id }}" @required($required)
                {{ $attributes->except('class')->class(['form-input pr-10', 'is-invalid' => $hasError]) }}>
            <button type="button" @click="show = !show" class="absolute top-1/2 right-2.5 -translate-y-1/2 cursor-pointer text-muted-foreground hover:text-foreground" tabindex="-1" :aria-label="show ? '{{ __('Hide') }}' : '{{ __('Show') }}'">
                <x-icon name="eye" class="size-4" x-show="!show" />
                <x-icon name="eye-off" class="size-4" x-show="show" x-cloak />
            </button>
        </div>
    @else
        <input type="{{ $type }}" name="{{ $name }}" id="{{ $id }}" @required($required)
            @if ($type !== 'file') value="{{ old($key, $value) }}" @endif
            {{ $attributes->except('class')->class(['form-input', 'is-invalid' => $hasError]) }}>
    @endif
    @if ($hint)<span class="form-hint">{{ $hint }}</span>@endif
    <span class="form-error error_{{ $id }}">{{ $errors->first($key) }}</span>
</div>
