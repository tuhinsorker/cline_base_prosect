{{--
    Command palette (shadcn/ui "Command" dialog). Opens with Ctrl/⌘ + K or "/", or the header search button.
    "Pages" comes from the sidebar menu (only what this user may see); "Actions" are listed below.
    Open it from anywhere with: window.dispatchEvent(new CustomEvent('command-palette'))
--}}
@php
    $pages = [];
    foreach (\App\Support\Sidebar::for(auth()->user()) as $item) {
        if (isset($item['children'])) {
            foreach ($item['children'] as $child) {
                $pages[] = ['label' => $child['label'], 'hint' => $item['label'], 'url' => $child['url'], 'icon' => $item['icon']];
            }
        } elseif (isset($item['url'])) {
            $pages[] = ['label' => $item['label'], 'hint' => null, 'url' => $item['url'], 'icon' => $item['icon']];
        }
    }

    $actions = [['label' => __('language.profile'), 'url' => route('myProfile'), 'icon' => 'user-circle']];
    if (auth()->user()->can('read_application')) {
        $actions[] = ['label' => __('language.settings'), 'url' => route('applications.application'), 'icon' => 'settings'];
    }
    $actions[] = ['label' => __('Toggle dark mode'), 'action' => 'theme', 'icon' => 'moon'];
    $actions[] = ['label' => __('Logout'), 'action' => 'logout', 'icon' => 'logout'];

    $groups = [
        ['name' => __('Pages'), 'items' => $pages],
        ['name' => __('Actions'), 'items' => $actions],
    ];
    $iconNames = collect($pages)->merge($actions)->pluck('icon')->push('chevron-right')->unique();
@endphp

<div x-data="commandPalette(@js($groups))"
    @keydown.window="onGlobalKey($event)"
    @command-palette.window="show()">

    {{-- Icon markup rendered once, cloned by name into each row --}}
    <template x-ref="icons">
        @foreach ($iconNames as $icon)
            <span data-icon="{{ $icon }}"><x-icon :name="$icon" class="size-4" /></span>
        @endforeach
    </template>

    {{-- Trigger (header) --}}
    <button type="button" @click="show()" aria-label="{{ __('Search') }}"
        class="hidden h-8 w-56 items-center gap-2 rounded-md border border-input bg-muted/50 px-2.5 text-sm text-muted-foreground shadow-theme-xs transition-colors hover:bg-accent hover:text-accent-foreground md:flex lg:w-64">
        <x-icon name="search" class="size-4 shrink-0" />
        <span class="flex-1 truncate text-left rtl:text-right">{{ __('Search...') }}</span>
        <kbd class="pointer-events-none inline-flex h-5 items-center gap-0.5 rounded border border-border bg-background px-1.5 font-mono text-[10px] font-medium text-muted-foreground" x-text="isMac ? '⌘K' : 'Ctrl K'"></kbd>
    </button>
    <button type="button" @click="show()" aria-label="{{ __('Search') }}" class="btn btn-ghost btn-icon size-8 md:hidden">
        <x-icon name="search" class="size-4" />
    </button>

    {{-- Dialog --}}
    <template x-teleport="body">
        <div x-show="open" x-cloak class="fixed inset-0 z-[100000] flex items-start justify-center p-4 pt-[12vh]" role="dialog" aria-modal="true" aria-label="{{ __('Search') }}">
            <div x-show="open" x-transition.opacity.duration.150ms @click="hide()" class="absolute inset-0 bg-black/50"></div>

            <div x-show="open"
                x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                @keydown.escape.prevent.stop="hide()"
                class="relative w-full max-w-xl overflow-hidden rounded-xl border border-border bg-popover p-2 text-popover-foreground shadow-theme-xl ring-4 ring-muted/60">

                {{-- Search input --}}
                <div class="flex h-11 items-center gap-2 rounded-lg border border-input bg-muted/60 px-3">
                    <x-icon name="search" class="size-4 shrink-0 text-muted-foreground" />
                    <input id="command-palette-input" x-model="query" type="text" autocomplete="off" spellcheck="false"
                        @keydown.arrow-down.prevent="move(1)" @keydown.arrow-up.prevent="move(-1)"
                        @keydown.home.prevent="go(0)" @keydown.end.prevent="go(flat.length - 1)"
                        @keydown.enter.prevent="run(flat[active])"
                        placeholder="{{ __('Type a command or search...') }}"
                        role="combobox" aria-controls="command-palette-list" :aria-activedescendant="flat.length ? 'cmd-item-' + active : null"
                        class="h-full w-full border-0 bg-transparent p-0 text-sm text-foreground shadow-none outline-none placeholder:text-muted-foreground focus:ring-0">
                </div>

                {{-- Results --}}
                <div id="command-palette-list" role="listbox" class="no-scrollbar mt-2 max-h-[min(60vh,400px)] overflow-y-auto">
                    <template x-for="group in filtered" :key="group.name">
                        <div class="pb-1">
                            <div class="px-2 pt-2 pb-1 text-xs font-medium text-muted-foreground" x-text="group.name"></div>
                            <template x-for="item in group.items" :key="item.index">
                                <div :id="'cmd-item-' + item.index" role="option" :aria-selected="active === item.index"
                                    @click="run(item)" @mousemove="active = item.index"
                                    :class="active === item.index ? 'bg-accent text-accent-foreground' : ''"
                                    class="flex cursor-pointer items-center gap-3 rounded-md px-2 py-2 text-sm select-none">
                                    <span class="shrink-0 text-muted-foreground" x-html="icon(item.icon)"></span>
                                    <span class="truncate" x-text="item.label"></span>
                                    <span x-show="item.hint" class="ml-auto truncate pl-2 text-xs text-muted-foreground rtl:mr-auto rtl:ml-0 rtl:pr-2 rtl:pl-0" x-text="item.hint"></span>
                                </div>
                            </template>
                        </div>
                    </template>

                    <p x-show="!flat.length" class="py-6 text-center text-sm text-muted-foreground">{{ __('No results found.') }}</p>
                </div>

                {{-- Footer hints --}}
                <div class="mt-1 hidden items-center gap-4 border-t border-border px-2 pt-2 text-xs text-muted-foreground sm:flex">
                    <span class="flex items-center gap-1"><kbd class="rounded border border-border bg-muted px-1 font-mono">↑</kbd><kbd class="rounded border border-border bg-muted px-1 font-mono">↓</kbd> {{ __('Navigate') }}</span>
                    <span class="flex items-center gap-1"><kbd class="rounded border border-border bg-muted px-1 font-mono">↵</kbd> {{ __('Open') }}</span>
                    <span class="flex items-center gap-1"><kbd class="rounded border border-border bg-muted px-1 font-mono">Esc</kbd> {{ __('Close') }}</span>
                </div>
            </div>
        </div>
    </template>

    <form x-ref="logout" method="POST" action="{{ route('logout') }}" class="hidden">@csrf</form>
</div>
