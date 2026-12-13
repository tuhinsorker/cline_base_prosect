{{--
    Stand-alone error page (no auth, no sidebar, no database), shadcn style.
    The code pages set: @section('title'), @section('code'), @section('message').
    If the Vite build is missing, a small inline stylesheet keeps the page readable.
--}}
@php
    $code = trim($__env->yieldContent('code'));
    $hints = [
        '401' => __('You need to sign in to see this page.'),
        '403' => __('You do not have permission to open this page.'),
        '404' => __('The page you are looking for does not exist or has been moved.'),
        '419' => __('Your session has expired. Please refresh the page and try again.'),
        '429' => __('Too many requests. Please wait a moment and try again.'),
        '500' => __('Something went wrong on our side. Please try again later.'),
        '503' => __('We are doing some maintenance. Please check back soon.'),
    ];
    $hasBuild = file_exists(public_path('build/manifest.json'));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('public/assets/images/favicon.svg') }}" type="image/svg+xml">
    <script>
        try { if (localStorage.getItem('darkMode') === 'true') document.documentElement.classList.add('dark'); } catch (e) {}
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&display=swap" rel="stylesheet">
    @if ($hasBuild)
        @php
            try {
                echo app(\Illuminate\Foundation\Vite::class)(['resources/css/app.css'])->toHtml();
            } catch (\Throwable $e) {
                $hasBuild = false;
            }
        @endphp
    @endif
    @unless ($hasBuild)
        <style>
            body { margin: 0; font-family: ui-sans-serif, system-ui, sans-serif; background: #fff; color: #0a0a0a; }
            .err-wrap { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; text-align: center; }
            .err-code { font-size: 96px; font-weight: 700; color: #171717; margin: 0; line-height: 1; }
            .err-title { font-size: 24px; font-weight: 600; margin: 16px 0 8px; }
            .err-text { color: #737373; margin: 0 0 32px; }
            .err-btn { display: inline-block; background: #171717; color: #fff; padding: 12px 20px; border-radius: 8px; text-decoration: none; font-weight: 500; }
            .err-logo, .err-grid, .err-icon { display: none; }
        </style>
    @endunless
</head>
<body class="bg-background font-sans">
    <div class="err-wrap relative z-1 flex min-h-screen flex-col items-center justify-center overflow-hidden p-6">
        {{-- Faint grid in the corners, subtle background pattern --}}
        <svg class="err-grid pointer-events-none absolute top-0 right-0 -z-1 w-full max-w-[250px] text-gray-200 xl:max-w-[450px] dark:text-gray-800" viewBox="0 0 450 254" fill="none" aria-hidden="true">
            <defs><pattern id="errGrid" width="36" height="36" patternUnits="userSpaceOnUse"><path d="M36 0H0V36" stroke="currentColor" /></pattern></defs>
            <rect width="450" height="254" fill="url(#errGrid)" />
        </svg>
        <svg class="err-grid pointer-events-none absolute bottom-0 left-0 -z-1 w-full max-w-[250px] rotate-180 text-gray-200 xl:max-w-[450px] dark:text-gray-800" viewBox="0 0 450 254" fill="none" aria-hidden="true">
            <rect width="450" height="254" fill="url(#errGrid)" />
        </svg>

        <div class="mx-auto w-full max-w-[472px] text-center">
            <a href="{{ url('/') }}" class="err-logo mb-10 inline-block">
                <img src="{{ asset('public/assets/images/logo.svg') }}" alt="{{ config('app.name') }}" class="h-9 dark:hidden">
                <img src="{{ asset('public/assets/images/logo-dark.svg') }}" alt="{{ config('app.name') }}" class="hidden h-9 dark:block">
            </a>

            <p class="err-code font-mono text-[96px] leading-none font-semibold tracking-tighter text-foreground sm:text-[140px]">{{ $code ?: '!' }}</p>

            <h1 class="err-title mt-6 mb-3 text-2xl font-semibold text-foreground sm:text-3xl">@yield('message')</h1>
            <p class="err-text mb-8 text-base text-muted-foreground">{{ $hints[$code] ?? __('Something went wrong.') }}</p>

            <a href="{{ url('/') }}" class="err-btn btn btn-primary">
                {{ __('Back to home') }}
            </a>
        </div>

        <p class="absolute bottom-6 left-1/2 -translate-x-1/2 text-center text-sm text-muted-foreground">&copy; {{ date('Y') }} {{ config('app.name') }}</p>
    </div>
</body>
</html>
