{{-- Header (shadcn/ui style): sidebar toggle, page title, language, dark mode, user menu --}}
@php
    $user = auth()->user();
    $languages = lang_setting();
    $currentLang = $languages->firstWhere('value', app()->getLocale());
    $menuItem = 'flex w-full items-center gap-2 rounded-sm px-2 py-1.5 text-sm text-popover-foreground outline-none transition-colors hover:bg-accent hover:text-accent-foreground';
@endphp
<header class="sticky top-0 z-50 flex h-16 w-full shrink-0 items-center border-b border-border bg-background/95 backdrop-blur supports-[backdrop-filter]:bg-background/80">
    <div class="flex grow items-center justify-between gap-3 px-4 md:px-6">
        <div class="flex min-w-0 items-center gap-2">
            <button type="button" @click.stop="sidebarToggle = !sidebarToggle" aria-label="{{ __('Toggle sidebar') }}" class="btn btn-ghost btn-icon -ml-1.5 size-8">
                <x-icon name="menu" class="size-4" />
            </button>
            <span class="mx-1 hidden h-4 w-px bg-border sm:block"></span>
            <h1 class="hidden truncate text-sm font-medium text-foreground sm:block">@yield('title')</h1>
        </div>

        <div class="flex items-center gap-1.5">
            {{-- Search / command palette (Ctrl/⌘ + K) --}}
            @include('backend.layouts.partials.command-palette')

            {{-- Language --}}
            @if ($languages->count() > 1)
                <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false">
                    <button type="button" @click="open = !open" aria-label="{{ __('Switch language') }}" class="btn btn-ghost btn-sm px-2.5">
                        <x-icon name="language" class="size-4" />
                        <span class="hidden uppercase sm:inline">{{ $currentLang->value ?? app()->getLocale() }}</span>
                    </button>
                    <div x-show="open" x-cloak x-transition.origin.top.right class="absolute right-0 mt-1.5 min-w-44 rounded-md border border-border bg-popover p-1 shadow-theme-md">
                        @foreach ($languages as $lang)
                            <a href="{{ route('setting.localize.lang.switch', $lang->value) }}" class="{{ $menuItem }} justify-between">
                                {{ $lang->langname }}
                                @if (app()->getLocale() === $lang->value)<x-icon name="check" class="size-4" />@endif
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Dark mode --}}
            <button type="button" x-data="{ dark: document.documentElement.classList.contains('dark') }" @theme-changed.window="dark = $event.detail"
                @click="dark = !dark; document.documentElement.classList.toggle('dark', dark); localStorage.setItem('darkMode', dark)"
                aria-label="{{ __('Toggle dark mode') }}" class="btn btn-ghost btn-icon size-8">
                <x-icon name="moon" class="size-4" x-show="!dark" />
                <x-icon name="sun" class="size-4" x-show="dark" x-cloak />
            </button>

            {{-- User menu --}}
            <div class="relative ml-1" x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false">
                <button type="button" @click="open = !open" class="flex items-center rounded-full outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50" aria-label="{{ __('Account') }}">
                    <img src="{{ userAvatar($user) }}" alt="" class="size-8 rounded-full object-cover">
                </button>
                <div x-show="open" x-cloak x-transition.origin.top.right class="absolute right-0 mt-1.5 w-60 rounded-md border border-border bg-popover p-1 shadow-theme-md">
                    <div class="flex items-center gap-2 px-2 py-1.5">
                        <img src="{{ userAvatar($user) }}" alt="" class="size-8 rounded-lg object-cover">
                        <div class="min-w-0 leading-tight">
                            <span class="block truncate text-sm font-medium text-popover-foreground">{{ $user->full_name }}</span>
                            <span class="block truncate text-xs text-muted-foreground">{{ $user->email }}</span>
                        </div>
                    </div>
                    <div class="-mx-1 my-1 h-px bg-border"></div>
                    <a href="{{ route('myProfile') }}" class="{{ $menuItem }}">
                        <x-icon name="user-circle" class="size-4 text-muted-foreground" />{{ __('language.profile') }}
                    </a>
                    @can('read_application')
                        <a href="{{ route('applications.application') }}" class="{{ $menuItem }}">
                            <x-icon name="settings" class="size-4 text-muted-foreground" />{{ __('language.settings') }}
                        </a>
                    @endcan
                    <div class="-mx-1 my-1 h-px bg-border"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="{{ $menuItem }} cursor-pointer text-destructive! hover:bg-destructive/10!">
                            <x-icon name="logout" class="size-4" />{{ __('Logout') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
