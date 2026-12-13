@extends('backend.layouts.app')
@section('title', __('language.activity_log'))

@push('css')
    <style>
        #activity-log-table .log-changes summary { cursor: pointer; white-space: nowrap; }
        #activity-log-table .log-changes table { min-width: 280px; }
        #activity-log-table .log-changes td { word-break: break-word; }
    </style>
@endpush

@section('content')
    <div x-data="{ filters: false }">
        <x-page-header :title="__('language.activity_log')" :breadcrumbs="[['label' => __('Settings')], ['label' => __('language.activity_log')]]">
            <x-slot:actions>
                <x-button type="button" variant="outline" size="sm" icon="search" @click="filters = !filters">{{ __('language.filter') }}</x-button>
                @can('delete_activity_log')
                    <x-button type="button" variant="danger" size="sm" icon="trash" class="delete-all">{{ __('language.delete_selected_items') }}</x-button>
                    <input type="hidden" name="delete_activity_log_url" value="{{ route('multiple_delete_activity_log') }}">
                @endcan
            </x-slot:actions>
        </x-page-header>

        <div x-show="filters" x-collapse x-cloak class="mb-6">
            <x-card>
                <div class="grid grid-cols-1 items-end gap-4 md:grid-cols-2 xl:grid-cols-5">
                    <div>
                        <label class="form-label" for="user_name">{{ __('language.user_name') }}</label>
                        <select id="user_name" class="form-select" data-url="{{ route('user.search') }}"></select>
                    </div>
                    <x-select name="log_event" id="log_event" :label="__('Action')" :placeholder="__('All')" :options="[
                        'created' => __('Created'),
                        'updated' => __('Updated'),
                        'deleted' => __('Deleted'),
                        'payment' => __('Payment'),
                        'auto-closed' => __('Auto-closed'),
                    ]" />
                    <x-input name="log_from" type="date" :label="__('From')" />
                    <x-input name="log_to" type="date" :label="__('To')" />
                    {{-- Sent to the server as "from - to" --}}
                    <input type="hidden" id="log_date">
                    <div class="flex gap-2">
                        <x-button type="button" id="filter" icon="search">{{ __('language.find') }}</x-button>
                        <x-button type="button" variant="outline" id="search-reset" icon="refresh">{{ __('language.reset') }}</x-button>
                    </div>
                </div>
            </x-card>
        </div>

        <x-card :title="__('language.activity_log')" :subtitle="__('Newest first. Open “Changes” to see what was changed; passwords and tokens are never shown.')">
            {{ $dataTable->table() }}
        </x-card>
    </div>
@endsection

@push('js')
    {{ $dataTable->scripts(attributes: ['type' => 'module']) }}
    <script src="{{ url('Modules/Setting/Resources/assets/js/activity_log.js?v_' . date('h_i')) }}"></script>
@endpush
