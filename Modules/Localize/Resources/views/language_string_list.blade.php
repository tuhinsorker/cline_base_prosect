@extends('backend.layouts.app')
@section('title', __('language.language_string_list'))
@section('content')
    @include('backend.layouts.common.validation')
    <x-page-header :title="__('language.language_string_list')" :breadcrumbs="[['label' => __('language.settings')], ['label' => __('language.language_string_list')]]">
        <x-slot:actions>
            <x-button type="button" icon="plus" data-modal-open="#addLanguageString">{{ __('language.add_string') }}</x-button>
        </x-slot:actions>
    </x-page-header>

    @include('localize::language_string_add')

    <div class="card">
        <div class="table-wrap">
            <table class="table" id="example">
                <thead>
                    <tr>
                        <th class="w-16">{{ __('language.sl') }}</th>
                        <th>{{ __('language.string_name') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($languageStringList as $key => $data)
                        <tr>
                            <td>{{ $languageStringList->firstItem() + $key }}</td>
                            <td class="font-medium text-foreground">{{ $data->key }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2"><x-empty-state icon="language" :title="__('No strings yet')" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($languageStringList->hasPages())
            <div class="border-t border-gray-100 px-5 py-4 dark:border-gray-800">{{ $languageStringList->links() }}</div>
        @endif
    </div>
@endsection

@push('js')
    <script src="{{ url('Modules/Localize/Resources/assets/js/lang.js') }}"></script>
@endpush
