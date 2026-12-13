{{--
    Guest pages (sign in, password reset), shadcn-style sign-in layout: the form on the left,
    the brand panel on the right (hidden on small screens).
        @extends('backend.layouts.auth')
        @section('title', __('language.login'))
        @section('content') ... @endsection
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('backend.layouts.partials.head')
</head>
<body class="bg-background">
    @php $app = app_setting(); @endphp
    <div class="relative flex min-h-screen w-full flex-col justify-center lg:flex-row">
        <div class="flex w-full flex-1 flex-col p-6 sm:p-10 lg:w-1/2">
            <div class="flex items-center justify-between">
                <a href="{{ url('/') }}">
                    <img src="{{ $app->logo }}" alt="{{ $app->title }}" class="h-9 {{ $app->has_custom_logo ? '' : 'dark:hidden' }}">
                    @unless ($app->has_custom_logo)
                        <img src="{{ asset('public/assets/images/logo-dark.svg') }}" alt="{{ $app->title }}" class="hidden h-9 dark:block">
                    @endunless
                </a>
                <button type="button" x-data="{ dark: document.documentElement.classList.contains('dark') }"
                    @click="dark = !dark; document.documentElement.classList.toggle('dark', dark); localStorage.setItem('darkMode', dark)"
                    aria-label="{{ __('Toggle dark mode') }}"
                    class="btn btn-ghost btn-icon size-8">
                    <x-icon name="moon" class="size-4" x-show="!dark" />
                    <x-icon name="sun" class="size-4" x-show="dark" x-cloak />
                </button>
            </div>

            <div class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center py-10">
                @include('backend.layouts.common.message')
                @yield('content')
            </div>

            <p class="text-center text-xs text-muted-foreground">&copy; {{ date('Y') }} {{ $app->title }}</p>
        </div>

        <div class="relative hidden w-full items-center justify-center overflow-hidden border-l border-border bg-muted lg:flex lg:w-1/2 dark:bg-card">
            {{-- Grid pattern --}}
            <svg class="absolute inset-0 h-full w-full text-foreground/[0.06] [mask-image:radial-gradient(ellipse_at_center,black_30%,transparent_75%)]" aria-hidden="true">
                <defs><pattern id="authGrid" width="48" height="48" patternUnits="userSpaceOnUse"><path d="M48 0H0V48" fill="none" stroke="currentColor" /></pattern></defs>
                <rect width="100%" height="100%" fill="url(#authGrid)" />
            </svg>
            <div class="relative z-1 flex max-w-sm flex-col items-center text-center">
                <img src="{{ $app->sidebar_collapsed_logo }}" alt="" class="size-16">
                <h2 class="mt-6 text-2xl font-semibold tracking-tight text-foreground">{{ $app->title }}</h2>
                <p class="mt-2 text-muted-foreground">{{ __('Patients, staff and services in one place.') }}</p>
            </div>
        </div>
    </div>

    <script src="{{ asset('public/assets/vendor/jquery.min.js') }}"></script>
    <script src="{{ asset('public/assets/vendor/toastr.min.js') }}"></script>
    {!! Toastr::message() !!}
    @stack('js')
</body>
</html>
