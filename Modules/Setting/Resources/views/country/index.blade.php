@extends('backend.layouts.app')
@section('title', __('Countries'))

@section('content')
    <x-page-header :title="__('Countries')" :breadcrumbs="[['label' => __('Settings')], ['label' => __('Countries')]]">
        @can('create_country')
            <x-slot:actions>
                <x-button type="button" size="sm" icon="plus" data-modal-open="#create-country">{{ __('Add Country') }}</x-button>
            </x-slot:actions>
        @endcan
    </x-page-header>

    <x-card :padding="false">
        @if ($countries->isEmpty())
            <x-empty-state icon="flag" :title="__('No countries yet')" :text="__('Add the first country.')" />
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="w-20">{{ __('language.sl') }}</th>
                            <th>{{ __('language.country_name') }}</th>
                            <th>{{ __('language.country_code') }}</th>
                            <th>{{ __('language.status') }}</th>
                            <th class="w-28 text-right">{{ __('language.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($countries as $key => $country)
                            <tr>
                                <td>#{{ $key + 1 }}</td>
                                <td class="font-medium text-foreground">{{ $country->country_name }}</td>
                                <td>{{ $country->country_code }}</td>
                                <td>
                                    @if ($country->is_active == 1)
                                        <x-badge variant="success">{{ __('language.active') }}</x-badge>
                                    @else
                                        <x-badge variant="error">{{ __('language.inactive') }}</x-badge>
                                    @endif
                                </td>
                                <td class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        @can('update_country')
                                            <x-button type="button" variant="soft-primary" size="sm" icon="edit" iconOnly :title="__('Edit')" data-modal-open="#update-country-{{ $country->id }}" />
                                        @endcan
                                        @can('delete_country')
                                            <x-button type="button" variant="soft-danger" size="sm" icon="trash" iconOnly :title="__('Delete')" class="delete-confirm" data-route="{{ route('countries.destroy', $country->uuid) }}" />
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-card>

    @can('create_country')
        @include('setting::country.modal.create')
    @endcan
    @can('update_country')
        @foreach ($countries as $country)
            @include('setting::country.modal.edit')
        @endforeach
    @endcan
@endsection

@push('js')
    <script>
        $(function () {
            $(document).on('click', '.delete-confirm', function () {
                var url = $(this).data('route');
                window.confirmAction({ text: @json(__('This country will be deleted.')), confirm: @json(__('Yes, delete')) }).then(function (ok) {
                    if (!ok) { return; }
                    $.ajax({ type: 'DELETE', url: url, dataType: 'json' })
                        .done(function () { window.location.reload(); })
                        .fail(function () { toastr.error(@json(__('Something went wrong'))); });
                });
            });
        });
    </script>
@endpush
