{{-- <x-stat-card :label="__('Users')" :value="$count" icon="users" :hint="__('All accounts')" tone="success" />   tone: brand | success | warning | error --}}
@props(['label', 'value', 'icon' => 'chart', 'hint' => null, 'tone' => 'brand'])
@php
    $tones = [
        'brand' => 'text-muted-foreground',
        'success' => 'text-green-600 dark:text-green-400',
        'warning' => 'text-amber-600 dark:text-amber-400',
        'error' => 'text-destructive',
    ];
@endphp
<div {{ $attributes->merge(['class' => 'card p-6']) }}>
    <div class="flex items-center justify-between gap-3">
        <span class="text-sm font-medium text-card-foreground">{{ $label }}</span>
        <x-icon :name="$icon" class="size-4 shrink-0 {{ $tones[$tone] ?? $tones['brand'] }}" />
    </div>
    <div class="mt-3 text-2xl font-bold tracking-tight text-card-foreground tabular-nums">{{ $value }}</div>
    @if ($hint)<p class="mt-1 text-xs text-muted-foreground">{{ $hint }}</p>@endif
</div>
