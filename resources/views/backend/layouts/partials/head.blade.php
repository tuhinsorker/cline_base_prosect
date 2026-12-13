<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@hasSection('title')@yield('title') | @endif{{ app_setting()->title ?: config('app.name') }}</title>
<link rel="icon" href="{{ app_setting()->favicon }}">

{{-- Dark mode before the first paint, so the page never flashes white --}}
<script>
    if (localStorage.getItem('darkMode') === 'true') document.documentElement.classList.add('dark');
</script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=Geist+Mono:wght@400;500&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">

<link href="{{ asset('public/assets/vendor/select2.min.css') }}" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
@stack('css')
