@extends('backend.layouts.app')
@section('title', __('SMS Setup'))

@section('content')
    <x-page-header :title="__('SMS Setup')" :breadcrumbs="[['label' => __('Settings')], ['label' => __('SMS Setup')]]" />

    <form action="{{ route('sms.store') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ @$sms->id }}">

        <x-card :title="__('SMS Gateway')" :subtitle="__('Credentials of the SMS provider')">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <x-input name="api_key" :label="__('API Key')" :value="$sms?->api_key" autocomplete="off" required />
                <x-input name="sender_id" :label="__('Sender ID')" :value="$sms?->sender_id" />
                <x-select name="type" :label="__('SMS Type')" :options="['text' => __('Text'), 'unicode' => __('Unicode')]" :selected="$sms?->type ?? 'text'" required />
                <x-select name="label" :label="__('SMS Label')" :options="['transactional' => __('Transactional'), 'promotional' => __('Promotional')]" :selected="$sms?->label ?? 'transactional'" required />
                <div class="md:col-span-2">
                    <span class="form-label">{{ __('Active') }}</span>
                    <x-checkbox name="is_active" :label="__('Enable SMS sending')" :checked="$sms?->is_active ?? true" />
                </div>
            </div>
            <x-slot:footer>
                <div class="flex justify-end">
                    <x-button icon="check">{{ __('language.submit') }}</x-button>
                </div>
            </x-slot:footer>
        </x-card>
    </form>
@endsection
