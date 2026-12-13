@extends('backend.layouts.auth')
@section('title', __('Verify Your Email Address'))
@section('content')
    <div class="mb-6 flex size-14 items-center justify-center rounded-lg border border-border bg-card text-foreground shadow-theme-xs">
        <x-icon name="mail" class="size-7" />
    </div>
    <h1 class="mb-2 text-2xl font-semibold text-gray-800 sm:text-3xl dark:text-white/90">{{ __('Verify Your Email Address') }}</h1>

    @if (session('resent'))
        <x-alert variant="success" class="my-5">{{ __('A fresh verification link has been sent to your email address.') }}</x-alert>
    @endif

    <p class="mt-2 text-sm text-muted-foreground">
        {{ __('Before proceeding, please check your email for a verification link.') }}
        {{ __('If you did not receive the email') }},
    </p>
    <form method="POST" action="{{ route('verification.resend') }}" class="mt-6">
        @csrf
        <button type="submit" class="btn btn-primary w-full py-3">{{ __('click here to request another') }}</button>
    </form>
@endsection
