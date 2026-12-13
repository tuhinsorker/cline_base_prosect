@extends('backend.layouts.app')
@section('title', __('language.mail_setup'))

@section('content')
    <x-page-header :title="__('language.mail_setup')" :breadcrumbs="[['label' => __('Settings')], ['label' => __('language.mail_setup')]]" />

    <form action="{{ route('mails.store') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ @$mail->id }}">

        <x-card :title="__('SMTP')" :subtitle="__('The server the system sends its e-mails through')">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <x-input name="protocol" :label="__('language.protocol')" :value="$mail?->protocol" required />
                <x-input name="smtp_host" :label="__('language.smtp_host')" :value="$mail?->smtp_host" required />
                <x-input name="smtp_port" :label="__('language.smtp_port')" :value="$mail?->smtp_port" required />
                <x-input name="smtp_user" :label="__('language.smtp_user')" :value="$mail?->smtp_user" required />
                <x-input name="smtp_pass" :label="__('language.smtp_pass')" :value="$mail?->smtp_pass" autocomplete="off" required />
                <x-select name="mailtype" :label="__('language.mail_type')" :options="['html' => __('language.html'), 'text' => __('language.text')]" :selected="$mail?->mailtype" required />
            </div>
            <x-slot:footer>
                <div class="flex justify-end">
                    <x-button icon="check">{{ __('language.submit') }}</x-button>
                </div>
            </x-slot:footer>
        </x-card>
    </form>
@endsection
