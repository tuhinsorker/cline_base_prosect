@extends('backend.layouts.app')
@section('title', __('language.edit_role'))
@section('content')
    <x-page-header :title="__('language.edit_role') . ': ' . $role->name" :breadcrumbs="[['label' => __('language.role_list'), 'url' => route('role.list')], ['label' => $role->name]]">
        <x-slot:actions>
            <x-button :href="route('role.list')" variant="outline" size="sm" icon="list">{{ __('language.role_list') }}</x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="card">
        @include('usermanagement::role-management._role-form')
    </div>
@endsection
@push('js')
    <script src="{{ url('Modules/UserManagement/Resources/assets/js/roleAddEdit.js') }}"></script>
@endpush
