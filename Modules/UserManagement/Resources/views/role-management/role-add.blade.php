@extends('backend.layouts.app')
@section('title', __('language.add_role'))
@section('content')
    <x-page-header :title="__('language.add_role')" :breadcrumbs="[['label' => __('language.role_list'), 'url' => route('role.list')], ['label' => __('language.add_role')]]">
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
