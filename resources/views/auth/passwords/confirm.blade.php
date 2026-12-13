{{-- Asked again for the password before a sensitive page (password.confirm middleware). --}}
@extends('backend.layouts.auth')
@section('title', __('language.confirm_password'))
@section('content')
    <div class="mb-6 sm:mb-8">
        <h1 class="mb-2 text-2xl font-semibold text-gray-800 sm:text-3xl dark:text-white/90">{{ __('language.confirm_password') }}</h1>
        <p class="text-sm text-muted-foreground">{{ __('Please confirm your password before continuing.') }}</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf
        <x-input name="password" type="password" :label="__('language.password')" required autofocus autocomplete="current-password" :placeholder="__('language.password')" />
        <button type="submit" class="btn btn-primary w-full py-3">{{ __('language.confirm_password') }}</button>
    </form>

    @if (Route::has('password.request'))
        <p class="mt-5 text-center text-sm">
            <a href="{{ route('password.request') }}" class="font-medium text-foreground underline-offset-4 hover:underline">{{ __('Forgot Your Password?') }}</a>
        </p>
    @endif
@endsection
