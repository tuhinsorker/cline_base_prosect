{{--
    <x-card title="Users" subtitle="Everyone who can sign in">
        <x-slot:actions><x-button size="sm" icon="plus">Add</x-button></x-slot:actions>
        ...body...
        <x-slot:footer><x-button>Save</x-button></x-slot:footer>
    </x-card>
    :padding="false" removes the body padding (for full-width tables).
--}}
@props(['title' => null, 'subtitle' => null, 'padding' => true])
<div {{ $attributes->merge(['class' => 'card']) }}>
    @if ($title || isset($actions))
        <div class="card-header">
            <div>
                @if ($title)<h3 class="card-title">{{ $title }}</h3>@endif
                @if ($subtitle)<p class="card-subtitle">{{ $subtitle }}</p>@endif
            </div>
            @isset($actions)
                <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
            @endisset
        </div>
    @endif
    <div @class(['card-body' => $title || isset($actions), 'p-4 sm:p-6' => !($title || isset($actions)) && $padding, '!p-0' => !$padding])>
        {{ $slot }}
    </div>
    @isset($footer)
        <div class="card-footer">{{ $footer }}</div>
    @endisset
</div>
