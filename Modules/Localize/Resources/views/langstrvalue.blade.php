@extends('backend.layouts.app')
@section('title', __('language.language_list'))
@section('content')
    @include('backend.layouts.common.validation')
    <x-page-header :title="__('language.language_phrase_update') . ' (' . $langName->langname . ')'"
        :breadcrumbs="[['label' => __('language.settings')], ['label' => __('language.language_list'), 'url' => route('setting.localize.languagelist')], ['label' => $langName->langname]]">
        <x-slot:actions>
            <x-button variant="outline" icon="list" :href="route('setting.localize.languagelist')">{{ __('language.language_list') }}</x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="space-y-6">
        {{-- Bulk import / export --}}
        <x-card :title="__('language.language_cvs_file_information') . ' (' . $langName->langname . ')'">
            <x-slot:actions>
                <x-button variant="soft-success" size="sm" icon="download" :href="route('setting.localize.export_language_values', $langName->id)">{{ __('language.export_xlsx_file') }}</x-button>
            </x-slot:actions>

            <x-alert variant="warning">{{ __('language.language_phrase_value_bulk_upload_note') }}</x-alert>

            <form id="confirm_import" action="{{ route('setting.localize.import_language_values') }}" method="POST" enctype="multipart/form-data"
                class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-start">
                @csrf
                <input type="file" name="language_phrase_value_import" id="import_value" required class="input-file sr-only" accept=".xlsx, .xls, .csv">
                <div class="flex w-full max-w-md">
                    <span class="inline-flex items-center rounded-l-[10px] border border-r-0 border-gray-300 bg-gray-50 px-3 text-gray-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400">
                        <x-icon name="document" class="size-5" />
                    </span>
                    <input type="text" class="form-input file-name rounded-none" disabled placeholder="{{ __('Upload Your File') }}">
                    <button class="upload-field btn btn-outline rounded-l-none" type="button"><x-icon name="search" class="size-4" />{{ __('language.browse') }}</button>
                </div>
                <button type="button" class="btn btn-success confirm_import_button" disabled><x-icon name="upload" class="size-4" />{{ __('language.confirm_import') }}</button>
            </form>
            <span class="form-error" id="language_value_import_error"></span>
        </x-card>

        {{-- Phrase values --}}
        <form method="POST" action="{{ route('setting.localize.lanstrvaluestore') }}" class="card">
            @csrf
            <div class="card-header">
                <h3 class="card-title">{{ __('language.language_phrase_update') }} ({{ $langName->langname }})</h3>
            </div>
            <div class="card-body">
                {{ $dataTable->table() }}
            </div>
            <div class="card-footer flex justify-end">
                <x-button variant="primary" icon="check">{{ __('language.update') }}</x-button>
            </div>
        </form>
    </div>
@endsection

@push('js')
    {{ $dataTable->scripts(attributes: ['type' => 'module']) }}

    <script>
        $(function () {
            var $form = $('#confirm_import');
            var $file = $form.find('.input-file');
            var $button = $('.confirm_import_button');

            $form.on('click', '.upload-field', function () {
                $file.trigger('click');
            });

            $file.on('change', function () {
                var name = $(this).val().replace(/C:\\fakepath\\/i, '');
                $form.find('.file-name').val(name);
                $button.prop('disabled', !name);
                $('#language_value_import_error').text('');
            });

            $button.on('click', function () {
                if (!$file[0].files.length) {
                    return;
                }
                confirmAction({ title: 'Are you sure?', text: 'You want to Import Your Database', confirm: 'Yes, Import it!', danger: false }).then(function (ok) {
                    if (!ok) {
                        return;
                    }
                    var formData = new FormData();
                    formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
                    formData.append('language_phrase_value_import', $file[0].files[0]);
                    var label = $button.html();

                    $.ajax({
                        url: $form.attr('action'),
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        beforeSend: function () {
                            $button.prop('disabled', true).html('<span class="spinner"></span> ' + @js(__('language.please_wait')));
                        },
                    }).done(function (data) {
                        if (data && data.status === 'error') {
                            $('#language_value_import_error').text(data.message);
                            return;
                        }
                        $form.trigger('reset');
                        toastr.success('Language Import Successfully Done', 'Success', { timeOut: 5000 });
                        $('#language-value-table').DataTable().ajax.reload(null, false);
                    }).fail(function (xhr) {
                        $('#language_value_import_error').text((xhr.responseJSON && xhr.responseJSON.message) || 'The file could not be imported.');
                    }).always(function () {
                        $button.html(label).prop('disabled', !$file[0].files.length);
                    });
                });
            });
        });
    </script>
@endpush
