@extends('backend.layouts.app')
@section('title', __('language.permission_list'))
@section('content')
    <x-page-header :title="__('language.permission_list')">
        @can('create_permission_list')
            <x-slot:actions>
                <x-button type="button" size="sm" icon="plus" data-modal-open="#addPermission">{{ __('language.add_permission') }}</x-button>
            </x-slot:actions>
        @endcan
    </x-page-header>

    <x-card :padding="false" class="p-4 sm:p-5">
        {{ $dataTable->table() }}
    </x-card>

    @can('create_permission_list')
        @include('usermanagement::role-management.permission-create')
    @endcan
@endsection
@push('js')
    {{ $dataTable->scripts(attributes: ['type' => 'module']) }}
    <script src="{{ url('Modules/UserManagement/Resources/assets/js/permissionStoreandDelete.js') }}"></script>
@endpush
