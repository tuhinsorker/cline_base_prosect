{{-- Stock sign-up form. The register route is off by default (Auth::routes(['register' => false])). --}}
@extends('backend.layouts.auth')
@section('title', __('Register'))
@section('content')
    <div class="mb-6 sm:mb-8">
        <h1 class="mb-2 text-2xl font-semibold text-gray-800 sm:text-3xl dark:text-white/90">{{ __('Register') }}</h1>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf
        <x-input name="user_name" id="name" :label="__('Name')" required autofocus autocomplete="name" />
        <x-input name="email" type="email" :label="__('Email Address')" required autocomplete="email" />
        <x-input name="password" type="password" :label="__('Password')" required autocomplete="new-password" />
        <x-input name="password_confirmation" id="password-confirm" type="password" :label="__('Confirm Password')" required autocomplete="new-password" />
        <button type="submit" class="btn btn-primary w-full py-3">{{ __('Register') }}</button>
    </form>

    <p class="mt-5 text-center text-sm text-muted-foreground">
        <a href="{{ route('login') }}" class="font-medium text-foreground underline-offset-4 hover:underline">{{ __('language.sign_in') }}</a>
    </p>
@endsection
