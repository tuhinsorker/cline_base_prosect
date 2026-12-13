@extends('backend.layouts.app')
@section('title', __('language.menu_list'))
@section('content')
    <x-page-header :title="__('language.menu_list')">
        @can('create_menu_list')
            <x-slot:actions>
                <x-button type="button" size="sm" icon="plus" data-modal-open="#addmenu">{{ __('language.add_menu') }}</x-button>
            </x-slot:actions>
        @endcan
    </x-page-header>

    <x-card :padding="false" class="p-4 sm:p-5">
        {{ $dataTable->table() }}
    </x-card>

    @can('create_menu_list')
        @include('usermanagement::role-management.menu-create')
    @endcan

    {{-- The edit form is loaded into #editMenuData by detailsView() --}}
    <x-modal id="editMenu" :title="__('Edit Menu')" static>
        <div id="editMenuData"></div>
    </x-modal>
@endsection
@push('js')
    {{ $dataTable->scripts(attributes: ['type' => 'module']) }}
    <script src="{{ url('Modules/UserManagement/Resources/assets/js/menuStoreandDelete.js') }}"></script>
@endpush
