{{-- <x-empty-state icon="users" :title="__('No users yet')" :text="__('Add the first one.')" /> --}}
@props(['icon' => 'document', 'title', 'text' => null])
<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center px-6 py-12 text-center']) }}>
    <div class="flex size-12 items-center justify-center rounded-lg border border-border bg-card text-muted-foreground shadow-theme-xs">
        <x-icon :name="$icon" class="size-5" />
    </div>
    <h4 class="mt-4 text-base font-semibold text-foreground">{{ $title }}</h4>
    @if ($text)<p class="mt-1 max-w-sm text-sm text-muted-foreground">{{ $text }}</p>@endif
    {{ $slot }}
</div>
