{{--
    File input with a live preview.
    <x-image-upload name="logo" :label="__('Logo')" :src="$app->logo ? getImage($app->logo) : null" />
--}}
@props(['name', 'label' => null, 'src' => null, 'hint' => null, 'accept' => 'image/*', 'rounded' => false])
<div x-data="{ preview: @js($src) }" {{ $attributes->only('class') }}>
    @if ($label)<span class="form-label">{{ $label }}</span>@endif
    <div class="flex items-center gap-4">
        <div @class(['flex size-16 shrink-0 items-center justify-center overflow-hidden border border-border bg-muted', 'rounded-full' => $rounded, 'rounded-lg' => !$rounded])>
            <img x-show="preview" :src="preview" alt="" class="h-full w-full object-contain" x-cloak>
            <x-icon name="photo" class="size-6 text-muted-foreground" x-show="!preview" />
        </div>
        <div class="min-w-0 flex-1">
            <input type="file" name="{{ $name }}" id="{{ $name }}" accept="{{ $accept }}" class="form-input"
                @change="const f = $event.target.files[0]; if (f) preview = URL.createObjectURL(f)" {{ $attributes->except('class') }}>
            @if ($hint)<span class="form-hint">{{ $hint }}</span>@endif
            <span class="form-error error_{{ $name }}">{{ $errors->first($name) }}</span>
        </div>
    </div>
</div>
