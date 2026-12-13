{{--
    <x-modal id="userModal" :title="__('Add User')" size="lg">
        ...body...
        <x-slot:footer>
            <x-button variant="outline" type="button" data-modal-close>Cancel</x-button>
            <x-button form="userForm">Save</x-button>
        </x-slot:footer>
    </x-modal>
    Open: <x-button type="button" data-modal-open="#userModal">  or  Modal.open('#userModal')  or  $('#userModal').modal('show')
    size: sm | md | lg | xl     static: Esc and the backdrop do not close it
--}}
@props(['id', 'title' => null, 'size' => 'md', 'static' => false])
@php
    $width = ['sm' => 'max-w-md', 'md' => 'max-w-lg', 'lg' => 'max-w-3xl', 'xl' => 'max-w-5xl'][$size] ?? 'max-w-lg';
@endphp
<div id="{{ $id }}" data-modal @if ($static) data-static @endif role="dialog" aria-modal="true" @if ($title) aria-labelledby="{{ $id }}Title" @endif
    {{ $attributes->merge(['class' => 'fixed inset-0 z-[99999] hidden items-start justify-center overflow-y-auto p-4 sm:items-center sm:p-6']) }}>
    <div class="fixed inset-0 bg-black/50" @unless ($static) data-modal-close @endunless></div>
    <div class="relative my-8 w-full {{ $width }} rounded-lg border border-border bg-background shadow-theme-lg">
        @if ($title)
            <div class="flex items-start justify-between gap-4 px-6 pt-6">
                <h3 id="{{ $id }}Title" class="text-lg leading-none font-semibold tracking-tight text-foreground">{{ $title }}</h3>
                <button type="button" data-modal-close class="-mt-1.5 -mr-1.5 flex size-7 cursor-pointer items-center justify-center rounded-sm text-muted-foreground opacity-70 transition hover:bg-accent hover:opacity-100" aria-label="{{ __('Close') }}">
                    <x-icon name="x" class="size-4" />
                </button>
            </div>
        @endif
        <div class="modal-body px-6 py-5">
            {{ $slot }}
        </div>
        @isset($footer)
            <div class="flex flex-col-reverse gap-2 px-6 pb-6 sm:flex-row sm:justify-end">
                {{ $footer }}
            </div>
        @endisset
    </div>
</div>
