{{--
    <x-radio-group name="is_active" :label="__('Status')" :options="[1 => __('Active'), 0 => __('Inactive')]" :value="1" />
--}}
@props(['name', 'label' => null, 'options' => [], 'value' => null])
@php $current = old($name, $value); @endphp
<div {{ $attributes->only('class') }}>
    @if ($label)<span class="form-label">{{ $label }}</span>@endif
    <div class="flex flex-wrap items-center gap-5 pt-1">
        @foreach ($options as $optionValue => $text)
            <label class="inline-flex cursor-pointer items-center gap-2 text-sm text-foreground">
                <input type="radio" name="{{ $name }}" value="{{ $optionValue }}" class="form-radio" @checked((string) $current === (string) $optionValue)>
                {{ $text }}
            </label>
        @endforeach
    </div>
    <span class="form-error error_{{ $name }}">{{ $errors->first($name) }}</span>
</div>
