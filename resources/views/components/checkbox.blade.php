{{-- <x-checkbox name="is_active" :label="__('Active')" :checked="$sms->is_active" /> (value defaults to 1) --}}
@props(['name', 'label' => null, 'value' => 1, 'checked' => false, 'id' => null])
@php $id = $id ?? str_replace(['[', ']'], ['_', ''], $name) . (str_ends_with($name, '[]') ? '_' . $value : ''); @endphp
<label for="{{ $id }}" {{ $attributes->only('class')->merge(['class' => 'inline-flex cursor-pointer items-center gap-2.5 text-sm leading-none font-medium text-foreground select-none']) }}>
    <input type="checkbox" name="{{ $name }}" id="{{ $id }}" value="{{ $value }}" @checked(old(rtrim($name, '[]'), $checked)) {{ $attributes->except('class')->merge(['class' => 'form-check']) }}>
    @if ($label)<span>{{ $label }}</span>@endif
    {{ $slot }}
</label>
