{{-- <x-alert variant="success" dismissible>Saved.</x-alert>   variant: success | error | warning | info --}}
@props(['variant' => 'info', 'dismissible' => false])
@php $icon = ['success' => 'check-circle', 'error' => 'x-circle', 'warning' => 'warning', 'info' => 'info'][$variant] ?? 'info'; @endphp
<div x-data="{ open: true }" x-show="open" {{ $attributes->merge(['class' => 'alert alert-' . $variant]) }} role="alert">
    <x-icon :name="$icon" class="mt-0.5 size-4 shrink-0" />
    <div class="flex-1">{{ $slot }}</div>
    @if ($dismissible)
        <button type="button" @click="open = false" class="opacity-60 hover:opacity-100" aria-label="{{ __('Close') }}"><x-icon name="x" class="size-4" /></button>
    @endif
</div>
