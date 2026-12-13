@extends('backend.layouts.auth')
@section('title', __('language.reset_password'))
@section('content')
    <div class="mb-6 sm:mb-8">
        <h1 class="mb-2 text-2xl font-semibold text-gray-800 sm:text-3xl dark:text-white/90">{{ __('language.reset_password') }}</h1>
        <p class="text-sm text-muted-foreground">{{ __('language.reset_password_reset_instruction') }}</p>
    </div>

    @if (session('status'))
        <x-alert variant="success" class="mb-5">{{ session('status') }}</x-alert>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <x-input name="email" type="email" :label="__('language.email_address')" required autofocus autocomplete="email" :placeholder="__('language.email_address')" />
        <button type="submit" class="btn btn-primary w-full py-3">{{ __('language.send_password_reset_link') }}</button>
    </form>

    <p class="mt-5 text-center text-sm text-muted-foreground">
        {{ __('language.remember_password') }}
        <a href="{{ route('login') }}" class="font-medium text-foreground underline-offset-4 hover:underline">{{ __('language.sign_in') }}</a>
    </p>
@endsection
