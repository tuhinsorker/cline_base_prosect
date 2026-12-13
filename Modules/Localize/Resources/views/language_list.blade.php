@extends('backend.layouts.app')
@section('title', __('language.language_list'))
@section('content')
    @include('backend.layouts.common.validation')
    <x-page-header :title="__('language.language_list')" :breadcrumbs="[['label' => __('language.settings')], ['label' => __('language.language_list')]]">
        @can('create_language_list')
            <x-slot:actions>
                <x-button type="button" icon="plus" data-modal-open="#addLanguage">{{ __('language.add_language') }}</x-button>
            </x-slot:actions>
        @endcan
    </x-page-header>

    @can('create_language_list')
        @include('localize::languageAdd')
    @endcan

    <div class="card">
        <div class="table-wrap">
            <table class="table" id="example">
                <thead>
                    <tr>
                        <th class="w-16">{{ __('language.sl') }}</th>
                        <th>{{ __('language.name') }}</th>
                        <th>{{ __('language.code') }}</th>
                        <th>{{ __('language.status') }}</th>
                        <th class="!text-right">{{ __('language.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($languageList as $key => $data)
                        <tr>
                            <td>{{ $languageList->firstItem() + $key }}</td>
                            <td class="font-medium text-foreground">{{ $data->langname }}</td>
                            <td><code class="rounded bg-gray-100 px-1.5 py-0.5 text-xs text-gray-700 dark:bg-white/5 dark:text-gray-300">{{ $data->value }}</code></td>
                            <td>
                                @if ($data->value == App::getLocale())
                                    <x-badge variant="success">{{ __('language.active') }}</x-badge>
                                @endif
                            </td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    @if ($data->value == App::getLocale() && $data->value != 'en')
                                        <a href="{{ route('setting.localize.langValueSync', $data->id) }}" title="{{ __('Sync') }}"
                                            class="btn btn-soft-success btn-sm btn-icon syncr"><x-icon name="refresh" class="size-4" /></a>
                                    @endif
                                    @can('update_language_list')
                                        <a href="{{ route('setting.localize.languageStringValueindex', $data->id) }}" title="{{ __('Edit') }}"
                                            class="btn btn-soft-primary btn-sm"><x-icon name="edit" class="size-4" />{{ __('language.string') }}</a>
                                    @endcan
                                    @if ($data->value != 'en')
                                        @can('delete_language_list')
                                            <button type="button" title="{{ __('Delete') }}" class="btn btn-soft-danger btn-sm btn-icon delete-confirm"
                                                data-route="{{ route('setting.localize.langDestroy', $data->id) }}"
                                                data-csrf="{{ csrf_token() }}"><x-icon name="trash" class="size-4" /></button>
                                        @endcan
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><x-empty-state icon="language" :title="__('No languages yet')" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($languageList->hasPages())
            <div class="border-t border-gray-100 px-5 py-4 dark:border-gray-800">{{ $languageList->links() }}</div>
        @endif
    </div>
@endsection

@push('js')
    <script src="{{ url('Modules/Localize/Resources/assets/js/lang.js') }}"></script>
@endpush
