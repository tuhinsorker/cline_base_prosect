@extends('backend.layouts.app')
@section('title', __('language.user_list'))
@section('content')
    <x-page-header :title="__('language.user_list')">
        @can('create_user_list')
            <x-slot:actions>
                <x-button type="button" size="sm" icon="user-plus" data-modal-open="#addUser">{{ __('language.add_user') }}</x-button>
            </x-slot:actions>
        @endcan
    </x-page-header>

    <x-card :padding="false" class="p-4 sm:p-5">
        {{ $dataTable->table() }}
    </x-card>

    @can('create_user_list')
        @include('usermanagement::user-management.user-create')
    @endcan

    {{-- The edit form is loaded into #editUserData by detailsView() --}}
    <x-modal id="editUser" :title="__('language.edit_user')" size="lg" static>
        <div id="editUserData"></div>
    </x-modal>
@endsection
@push('js')
    {{ $dataTable->scripts(attributes: ['type' => 'module']) }}
    <script src="{{ url('Modules/UserManagement/Resources/assets/js/userList.js') }}"></script>
@endpush
