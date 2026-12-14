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

    <x-card :padding="false" class="p-4 sm:p-5">
        {{ $dataTable->table() }}
    </x-card>

    @can('create_country')
        @include('setting::country.modal.create')
    @endcan
    @can('update_country')
        @include('setting::country.modal.edit')
    @endcan
@endsection

@push('js')
    {{ $dataTable->scripts(attributes: ['type' => 'module']) }}
    <script>
        $(function () {
            var reloadTable = function () { $('#country-table').DataTable().ajax.reload(null, false); };

            function clearErrors($form) {
                $form.find('.form-error').text('');
                $form.find('.is-invalid').removeClass('is-invalid');
            }

            // Edit: fill the one edit modal from the row's button
            $(document).on('click', '.js-country-edit', function () {
                var d = $(this).data();
                var $form = $('#update-country-form');
                clearErrors($form);
                $form.attr('action', d.url);
                $form.find('[name="country_name"]').val(d.name);
                $form.find('[name="country_code"]').val(d.code);
                $form.find('[name="is_active"][value="' + d.active + '"]').prop('checked', true);
                Modal.open('#update-country');
            });

            // Add and edit both save over AJAX; errors show under their fields
            $(document).on('submit', '.js-country-form', function (e) {
                e.preventDefault();
                var $form = $(this);
                var $modal = $form.closest('[data-modal]');
                var $submit = $modal.find('button[form="' + this.id + '"]:not([type=reset])').prop('disabled', true);
                clearErrors($form);

                $.ajax({ url: $form.attr('action'), type: 'POST', data: $form.serialize(), dataType: 'json' })
                    .done(function (res) {
                        toastr.success(res.message);
                        Modal.close($modal[0]);
                        if ($form.is('#create-country-form')) { $form.trigger('reset'); }
                        reloadTable();
                    })
                    .fail(function (xhr) {
                        if (xhr.status === 422 && xhr.responseJSON) {
                            $.each(xhr.responseJSON.errors || {}, function (field, messages) {
                                var $input = $form.find('[name="' + field + '"]').addClass('is-invalid');
                                // The input component names its error span error_ + id, the radio group error_ + name
                                var key = $input.attr('type') === 'radio' ? field : $input.attr('id');
                                $form.find('.error_' + key).text(messages[0]);
                            });
                            $form.find('.is-invalid').first().trigger('focus');
                        } else {
                            toastr.error((xhr.responseJSON && xhr.responseJSON.message) || @json(__('Something went wrong')));
                        }
                    })
                    .always(function () { $submit.prop('disabled', false); });
            });

            $(document).on('click', '.js-country-delete', function () {
                var url = $(this).data('url');
                window.confirmAction({ text: @json(__('This country will be deleted.')), confirm: @json(__('Yes, delete')) }).then(function (ok) {
                    if (!ok) { return; }
                    $.ajax({ type: 'DELETE', url: url, dataType: 'json' })
                        .done(function (res) { toastr.success(res.message); reloadTable(); })
                        .fail(function () { toastr.error(@json(__('Something went wrong'))); });
                });
            });
        });
    </script>
@endpush
