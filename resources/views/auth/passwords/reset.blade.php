@extends('backend.layouts.auth')
@section('title', __('language.reset_password'))
@section('content')
    <div class="mb-6 sm:mb-8">
        <h1 class="mb-2 text-2xl font-semibold text-gray-800 sm:text-3xl dark:text-white/90">{{ __('language.reset_password') }}</h1>
        <p class="text-sm text-muted-foreground">{{ __('language.recover_password') }}</p>
    </div>

    <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-input name="email" type="email" :label="__('language.email_address')" :value="$email ?? null" required autofocus autocomplete="email" />
        <x-input name="password" type="password" :label="__('language.new_password')" required autocomplete="new-password" :placeholder="__('language.new_password')" />
        <x-input name="password_confirmation" id="password-confirm" type="password" :label="__('language.confirm_password')" required autocomplete="new-password" :placeholder="__('language.confirm_password')" />
        <button type="submit" class="btn btn-primary w-full py-3">{{ __('language.reset_password') }}</button>
    </form>

    <p class="mt-5 text-center text-sm text-muted-foreground">
        <a href="{{ route('login') }}" class="font-medium text-foreground underline-offset-4 hover:underline">{{ __('language.sign_in') }}</a>
    </p>
@endsection
