@extends('backend.layouts.app')
@section('title', __('language.edit_currency'))

@section('content')
    <x-page-header :title="__('language.edit_currency')" :breadcrumbs="[['label' => __('Settings')], ['label' => __('language.currency_list'), 'url' => route('currencies.index')], ['label' => __('language.edit_currency')]]">
        @can('read_currency')
            <x-slot:actions>
                <x-button :href="route('currencies.index')" variant="outline" size="sm" icon="list">{{ __('language.currency_list') }}</x-button>
            </x-slot:actions>
        @endcan
    </x-page-header>

    <form action="{{ route('currencies.update', $currency->id) }}" method="POST" class="max-w-3xl">
        @csrf
        @method('PATCH')
        <x-card :title="__('language.edit_currency')">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <x-input name="title" :label="__('language.title')" :value="$currency->title" required />
                <x-input name="symbol" :label="__('language.symbol')" :value="$currency->symbol" required />
                <x-select name="country_id" :label="__('language.country')" :options="$countries->pluck('country_name', 'id')" :selected="$currency->country_id" :placeholder="__('language.select_one')" required class="md:col-span-2" />
                <x-radio-group name="status" :label="__('language.status')" :options="[1 => __('language.active'), 0 => __('language.inactive')]" :value="$currency->status" class="md:col-span-2" />
            </div>
            <x-slot:footer>
                <div class="flex justify-end gap-3">
                    @can('read_currency')
                        <x-button :href="route('currencies.index')" variant="outline">{{ __('Cancel') }}</x-button>
                    @endcan
                    <x-button icon="check">{{ __('language.update') }}</x-button>
                </div>
            </x-slot:footer>
        </x-card>
    </form>
@endsection
