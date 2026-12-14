{{--
    Admin layout (shadcn/ui look). A page:
        @extends('backend.layouts.app')
        @section('title', __('Users'))
        @section('content') ... @endsection
        @push('css') ... @endpush     @push('js') ... @endpush
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app_setting()->rtl_ltr == 2 ? 'rtl' : 'ltr' }}">
<head>
    @include('backend.layouts.partials.head')
</head>
<body x-data="{ sidebarToggle: false }" class="@yield('body-class')">
    <div class="flex h-screen overflow-hidden">
        @include('backend.layouts.partials.sidebar')

        <div class="relative flex flex-1 flex-col overflow-x-hidden overflow-y-auto">
            @include('backend.layouts.partials.header')

            <main id="main-content" class="flex-1">
                <div class="mx-auto max-w-(--breakpoint-2xl) p-4 pb-20 md:px-6 md:pt-4 md:pb-6">
                    @include('backend.layouts.common.message')
                    @yield('content')
                </div>
            </main>

            <footer class="border-t border-border px-4 py-4 text-center text-xs text-muted-foreground md:px-6">
                {{ app_setting()->footer_text ?: '© ' . date('Y') . ' ' . config('app.name') }}
            </footer>
        </div>
    </div>

    @include('backend.layouts.partials.scripts')
</body>
</html>
