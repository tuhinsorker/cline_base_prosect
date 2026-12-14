{{--
    Page title and breadcrumb.
    <x-page-header :title="__('Users')" :breadcrumbs="[['label' => __('Settings')], ['label' => __('Users')]]">
        <x-slot:actions>...buttons...</x-slot:actions>
    </x-page-header>
    Without breadcrumbs: Home > title.
--}}
@props(['title', 'breadcrumbs' => null])
@php
    $crumbs = $breadcrumbs ?? [['label' => $title]];
    if (($crumbs[0]['label'] ?? null) !== __('language.dashboard')) {
        array_unshift($crumbs, ['label' => __('language.dashboard'), 'url' => url('dashboard')]);
    }
@endphp
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <div>
        <h2 class="text-xl leading-tight font-semibold tracking-tight text-foreground">{{ $title }}</h2>
        @if (count($crumbs) > 1)
        <nav aria-label="breadcrumb" class="mt-0.5">
            <ol class="flex flex-wrap items-center gap-1.5">
                @foreach ($crumbs as $crumb)
                    @if (!$loop->last)
                        <li class="inline-flex items-center gap-1.5 text-[13px] text-muted-foreground">
                            @if (!empty($crumb['url']))
                                <a href="{{ $crumb['url'] }}" class="transition-colors hover:text-foreground">{{ $crumb['label'] }}</a>
                            @else
                                {{ $crumb['label'] }}
                            @endif
                            <x-icon name="chevron-right" class="size-3.5" />
                        </li>
                    @else
                        <li class="text-[13px] text-foreground" aria-current="page">{{ $crumb['label'] }}</li>
                    @endif
                @endforeach
            </ol>
        </nav>
        @endif
    </div>
    @isset($actions)
        <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
    @endisset
</div>
