@extends('backend.layouts.app')
@section('title', __('language.currency_list'))

@section('content')
    <x-page-header :title="__('language.currency_list')" :breadcrumbs="[['label' => __('Settings')], ['label' => __('language.currency_list')]]">
        @can('create_currency')
            <x-slot:actions>
                <x-button :href="route('currencies.create')" size="sm" icon="plus">{{ __('language.add_currency') }}</x-button>
            </x-slot:actions>
        @endcan
    </x-page-header>

    <x-card :padding="false">
        @if ($currencies->isEmpty())
            <x-empty-state icon="banknotes" :title="__('No currencies yet')" :text="__('Add the first currency.')" />
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="w-20">{{ __('language.sl') }}</th>
                            <th>{{ __('language.title') }}</th>
                            <th>{{ __('language.symbol') }}</th>
                            <th>{{ __('language.country') }}</th>
                            <th>{{ __('language.status') }}</th>
                            <th class="w-28 text-right">{{ __('language.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($currencies as $key => $currency)
                            <tr>
                                <td>#{{ $key + 1 }}</td>
                                <td class="font-medium text-foreground">{{ $currency->title }}</td>
                                <td>{{ $currency->symbol }}</td>
                                <td>{{ $currency->country?->country_name }}</td>
                                <td>
                                    @if ($currency->status == 1)
                                        <x-badge variant="success">{{ __('language.active') }}</x-badge>
                                    @else
                                        <x-badge variant="error">{{ __('language.inactive') }}</x-badge>
                                    @endif
                                </td>
                                <td class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        @can('update_currency')
                                            <x-button :href="route('currencies.edit', $currency->id)" variant="soft-primary" size="sm" icon="edit" iconOnly :title="__('Edit')" />
                                        @endcan
                                        @can('delete_currency')
                                            <x-button type="button" variant="soft-danger" size="sm" icon="trash" iconOnly :title="__('Delete')" class="delete-confirm" data-route="{{ route('currencies.destroy', $currency->id) }}" />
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
@endsection

@push('js')
    <script>
        $(function () {
            $(document).on('click', '.delete-confirm', function () {
                var url = $(this).data('route');
                window.confirmAction({ text: @json(__('This currency will be deleted.')), confirm: @json(__('Yes, delete')) }).then(function (ok) {
                    if (!ok) { return; }
                    $.ajax({ type: 'DELETE', url: url, dataType: 'json' })
                        .done(function () { window.location.reload(); })
                        .fail(function () { toastr.error(@json(__('Something went wrong'))); });
                });
            });
        });
    </script>
@endpush
