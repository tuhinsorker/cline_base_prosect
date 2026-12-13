@extends('backend.layouts.app')
@section('title', __('language.application'))

@section('content')
    <x-page-header :title="__('Edit Application')" :breadcrumbs="[['label' => __('Settings')], ['label' => __('language.application')]]" />

    <form action="{{ route('applications.update', $app->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <x-card :title="__('General')" :subtitle="__('Name and contact details shown across the system')">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
                <x-input name="title" :label="__('language.title')" :value="$app->title" required />
                <x-input name="phone" :label="__('language.phone')" :value="$app->phone" required />
                <x-input name="address" :label="__('language.address')" :value="$app->address" required />
                <x-input name="website" :label="__('language.website')" :value="$app->website" />
                <x-input name="email" type="email" :label="__('language.email_address')" :value="$app->email" required />
                <x-input name="footer_text" :label="__('language.footer_text')" :value="$app->footer_text" required />
            </div>
        </x-card>

        <x-card :title="__('Application Logos')" :subtitle="__('Pick a file to replace an image; leave it empty to keep the current one')">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                <x-image-upload name="logo" :label="__('language.logo')" :src="app_setting()->logo" :hint="__('Recommended: 135 x 45 px')" />
                <x-image-upload name="sidebar_logo" :label="__('language.sidebar_logo')" :src="app_setting()->sidebar_logo" :hint="__('Recommended: 150 x 45 px')" />
                <x-image-upload name="sidebar_collapsed_logo" :label="__('language.sidebar_collapsed_logo')" :src="app_setting()->sidebar_collapsed_logo" :hint="__('Recommended: 90 x 90 px')" />
                <x-image-upload name="login_image" :label="__('language.login_image')" :src="app_setting()->login_image" :hint="__('Shown beside the sign-in form')" />
                <x-image-upload name="favicon" :label="__('language.favicon')" :src="app_setting()->favicon" :hint="__('Recommended: 60 x 60 px')" />
            </div>

            <x-slot:footer>
                <div class="flex justify-end">
                    <x-button icon="check">{{ __('language.submit') }}</x-button>
                </div>
            </x-slot:footer>
        </x-card>
    </form>
@endsection
