{{--
    Sidebar (shadcn/ui style). The menu is config/sidebar.php; App\Support\Sidebar keeps what this user may see.
    sidebarToggle (on <body>): on phones it opens the sidebar, on xl screens it collapses it to icons.
--}}
@php
    $menu = \App\Support\Sidebar::for(auth()->user());
    $openKey = collect($menu)->first(fn ($i) => isset($i['children']) && $i['active'])['key'] ?? '';
    $app = app_setting();
    $user = auth()->user();
@endphp
<div x-show="sidebarToggle" x-cloak @click="sidebarToggle = false" class="fixed inset-0 z-[99] bg-black/50 xl:hidden"></div>

<aside :class="sidebarToggle ? 'translate-x-0! xl:w-[68px]' : ''"
    class="sidebar fixed top-0 left-0 z-[9999] flex h-screen w-64 -translate-x-full flex-col border-r border-sidebar-border bg-sidebar transition-all duration-300 xl:static xl:translate-x-0 rtl:right-0 rtl:left-auto rtl:translate-x-full rtl:border-r-0 rtl:border-l rtl:xl:translate-x-0">

    {{-- Logo --}}
    <div :class="sidebarToggle ? 'xl:justify-center xl:px-0' : ''" class="flex h-16 shrink-0 items-center px-5">
        <a href="{{ url('dashboard') }}" class="flex items-center">
            <span :class="sidebarToggle ? 'xl:hidden' : ''">
                <img src="{{ $app->sidebar_logo }}" alt="{{ $app->title }}" class="h-8 max-w-[180px] object-contain {{ $app->has_custom_logo ? '' : 'dark:hidden' }}">
                @unless ($app->has_custom_logo)
                    <img src="{{ asset('public/assets/images/logo-dark.svg') }}" alt="{{ $app->title }}" class="hidden h-8 dark:block">
                @endunless
            </span>
            <img src="{{ $app->sidebar_collapsed_logo }}" alt="{{ $app->title }}" class="hidden size-8" :class="sidebarToggle ? 'xl:block' : ''">
        </a>
    </div>

    {{-- Menu --}}
    <div class="no-scrollbar flex flex-1 flex-col overflow-y-auto px-3">
        <nav x-data="{ selected: @js($openKey) }" class="pb-4">
            <ul class="flex flex-col gap-0.5">
                @foreach ($menu as $item)
                    @if (isset($item['heading']))
                        <li class="mt-4 first:mt-1">
                            <h3 class="flex h-8 items-center px-2.5 text-xs font-medium text-muted-foreground" :class="sidebarToggle ? 'xl:justify-center xl:px-0' : ''">
                                <span :class="sidebarToggle ? 'xl:hidden' : ''">{{ $item['heading'] }}</span>
                                <span class="hidden h-px w-5 bg-sidebar-border" :class="sidebarToggle ? 'xl:block' : ''"></span>
                            </h3>
                        </li>
                    @elseif (isset($item['children']))
                        {{-- Collapsed (icon-only) sidebar: the children open in a flyout beside the icon --}}
                        <li x-data="{
                                fly: false, pos: '', timer: null,
                                collapsed() { return this.sidebarToggle && window.matchMedia('(min-width: 1280px)').matches },
                                openFly() {
                                    if (!this.collapsed()) return;
                                    clearTimeout(this.timer);
                                    const r = this.$refs.trigger.getBoundingClientRect();
                                    const rtl = document.documentElement.dir === 'rtl';
                                    this.pos = `top:${Math.min(r.top, window.innerHeight - 40)}px;` + (rtl ? `right:${window.innerWidth - r.left + 8}px` : `left:${r.right + 8}px`);
                                    this.fly = true;
                                },
                                closeFly(delay = 120) { clearTimeout(this.timer); this.timer = setTimeout(() => this.fly = false, delay) },
                            }"
                            @mouseenter="openFly()" @mouseleave="closeFly()" @keydown.escape="fly = false"
                            @click.outside="fly = false">
                            <a href="#" x-ref="trigger"
                                @click.prevent="collapsed() ? (fly ? fly = false : openFly()) : (selected = (selected === @js($item['key']) ? '' : @js($item['key'])))"
                                class="group menu-item {{ $item['active'] ? 'menu-item-active' : 'menu-item-inactive' }}"
                                :class="sidebarToggle ? 'xl:justify-center xl:px-0' : ''" title="{{ $item['label'] }}" :aria-expanded="fly || selected === @js($item['key'])">
                                <x-icon :name="$item['icon']" class="size-4 shrink-0 {{ $item['active'] ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}" />
                                <span class="truncate" :class="sidebarToggle ? 'xl:hidden' : ''">{{ $item['label'] }}</span>
                                <x-icon name="chevron-right" class="menu-item-arrow size-4" ::class="[selected === @js($item['key']) ? 'rotate-90' : '', sidebarToggle ? 'xl:hidden' : '']" />
                            </a>
                            <template x-teleport="body">
                                <div x-show="fly && sidebarToggle" x-cloak x-transition.opacity.duration.100ms
                                    @mouseenter="clearTimeout(timer)" @mouseleave="closeFly()"
                                    :style="pos" class="fixed z-[10000] hidden min-w-48 rounded-md border border-border bg-popover p-1 text-popover-foreground shadow-theme-md xl:block">
                                    <div class="px-2 py-1.5 text-xs font-medium text-muted-foreground">{{ $item['label'] }}</div>
                                    @foreach ($item['children'] as $child)
                                        <a href="{{ $child['url'] }}"
                                            class="flex w-full items-center rounded-sm px-2 py-1.5 text-sm transition-colors hover:bg-accent hover:text-accent-foreground {{ $child['active'] ? 'bg-accent font-medium text-accent-foreground' : '' }}">{{ $child['label'] }}</a>
                                    @endforeach
                                </div>
                            </template>
                            <div x-show="selected === @js($item['key'])" x-collapse x-cloak :class="sidebarToggle ? 'xl:hidden' : ''">
                                <ul class="mx-3.5 mt-0.5 flex flex-col gap-0.5 border-l border-sidebar-border py-0.5 pl-2.5 rtl:border-r rtl:border-l-0 rtl:pr-2.5 rtl:pl-0">
                                    @foreach ($item['children'] as $child)
                                        <li>
                                            <a href="{{ $child['url'] }}" class="menu-dropdown-item {{ $child['active'] ? 'menu-dropdown-item-active' : 'menu-dropdown-item-inactive' }}">{{ $child['label'] }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </li>
                    @else
                        <li>
                            <a href="{{ $item['url'] }}" class="group menu-item {{ $item['active'] ? 'menu-item-active' : 'menu-item-inactive' }}"
                                :class="sidebarToggle ? 'xl:justify-center xl:px-0' : ''" title="{{ $item['label'] }}">
                                <x-icon :name="$item['icon']" class="size-4 shrink-0 {{ $item['active'] ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}" />
                                <span class="truncate" :class="sidebarToggle ? 'xl:hidden' : ''">{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </nav>
    </div>

    {{-- Signed-in user --}}
    <div class="shrink-0 border-t border-sidebar-border p-3">
        <a href="{{ route('myProfile') }}" class="flex items-center gap-2.5 rounded-md p-1.5 transition-colors hover:bg-sidebar-accent" :class="sidebarToggle ? 'xl:justify-center' : ''" title="{{ $user->full_name }}">
            <img src="{{ userAvatar($user) }}" alt="" class="size-8 shrink-0 rounded-lg object-cover">
            <span class="min-w-0 flex-1 leading-tight" :class="sidebarToggle ? 'xl:hidden' : ''">
                <span class="block truncate text-sm font-medium text-foreground">{{ $user->full_name }}</span>
                <span class="block truncate text-xs text-muted-foreground">{{ $user->email }}</span>
            </span>
        </a>
    </div>
</aside>
