{{-- <x-badge variant="success">Active</x-badge>   variant: success | warning | error | brand | gray --}}
@props(['variant' => 'gray'])
<span {{ $attributes->merge(['class' => 'badge badge-' . $variant]) }}>{{ $slot }}</span>
