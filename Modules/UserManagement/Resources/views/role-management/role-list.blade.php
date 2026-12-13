@extends('backend.layouts.app')
@section('title', __('language.assign_permission_to_role_list'))
@section('content')
    <x-page-header :title="__('language.role_list')">
        @can('create_role_list')
            <x-slot:actions>
                {{-- Opens the form in the modal below; the href is the no-JS fallback --}}
                <x-button :href="route('role.add')" size="sm" icon="plus" class="js-role-modal">{{ __('language.add_role') }}</x-button>
            </x-slot:actions>
        @endcan
    </x-page-header>

    <x-card :padding="false" class="p-4 sm:p-5">
        {{ $dataTable->table() }}
    </x-card>

    {{-- The role form (_role-modal) is loaded into .modal-content; closing goes through roleList.js
         so unsaved changes can be confirmed first. --}}
    <div id="roleModal" data-modal data-static role="dialog" aria-modal="true" aria-labelledby="roleModalLabel"
        class="fixed inset-0 z-[99999] hidden items-start justify-center overflow-y-auto p-4 sm:items-center sm:p-6">
        <div class="fixed inset-0 bg-black/50 js-role-modal-close"></div>
        <div class="modal-content relative my-8 w-full max-w-4xl rounded-lg border border-border bg-background shadow-theme-lg"></div>
    </div>
@endsection
@push('js')
    {{ $dataTable->scripts(attributes: ['type' => 'module']) }}
    <script src="{{ url('Modules/UserManagement/Resources/assets/js/roleAddEdit.js') }}"></script>
    <script src="{{ url('Modules/UserManagement/Resources/assets/js/roleList.js') }}"></script>
@endpush
