@extends('backend.layouts.auth')
@section('title', __('language.login'))
@section('content')
    <div class="mb-6 sm:mb-8">
        <h1 class="mb-2 text-2xl font-semibold text-gray-800 sm:text-3xl dark:text-white/90">{{ __('language.sign_in') }}</h1>
        <p class="text-sm text-muted-foreground">{{ __('Enter your email and password to sign in.') }}</p>
    </div>

    <form id="loginForm" action="{{ route('login') }}" method="POST" class="space-y-5"
        x-data="{ busy: false }" @submit="if (busy) { $event.preventDefault() } else { busy = true }" @pageshow.window="busy = false">
        @csrf

        <x-input name="email" type="email" :label="__('language.email_address')" required autofocus autocomplete="username"
            :placeholder="__('Enter Email Address')" />

        <x-input name="password" type="password" :label="__('language.password')" required autocomplete="current-password"
            :placeholder="__('Enter your Password')" />

        <div class="flex items-center justify-between">
            <x-checkbox name="remember" :label="__('Remember Me')" :checked="(bool) Cookie::get('email')" />
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm font-medium text-foreground underline-offset-4 hover:underline">{{ __('language.forgot_password') }}</a>
            @endif
        </div>

        <button type="submit" class="btn btn-primary w-full py-3" :disabled="busy" :aria-busy="busy">
            <span x-show="!busy">{{ __('language.sign_in') }}</span>
            <span x-show="busy" x-cloak class="inline-flex items-center gap-2"><span class="spinner size-4 text-current"></span>{{ __('Signing in...') }}</span>
        </button>
    </form>
@endsection
