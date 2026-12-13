{{--
    <x-button>Save</x-button>
    <x-button variant="outline" size="sm" icon="plus" href="{{ route('x') }}">Add</x-button>
    variant: primary | outline | danger | success | ghost | soft-primary | soft-success | soft-danger
    size: sm | md | lg     icon: a name from <x-icon>     iconOnly: square button, label goes to title
--}}
@props(['variant' => 'primary', 'size' => 'md', 'type' => 'submit', 'href' => null, 'icon' => null, 'iconOnly' => false])
@php
    $classes = 'btn btn-' . $variant . ($size === 'md' ? '' : ' btn-' . $size) . ($iconOnly ? ' btn-icon' : '');
    $iconClass = $size === 'sm' || $iconOnly ? 'size-4' : 'size-5';
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<x-icon :name="$icon" :class="$iconClass" />@endif
        @unless ($iconOnly){{ $slot }}@endunless
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<x-icon :name="$icon" :class="$iconClass" />@endif
        @unless ($iconOnly){{ $slot }}@endunless
    </button>
@endif
