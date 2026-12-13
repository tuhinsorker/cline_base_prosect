@extends('backend.layouts.app')
@section('title', __('language.user_type'))
@section('content')
    <x-page-header :title="__('language.user_type')">
        <x-slot:actions>
            <x-button type="button" size="sm" icon="plus" data-modal-open="#create-user-type">{{ __('Add User Type') }}</x-button>
        </x-slot:actions>
    </x-page-header>

    @include('backend.layouts.common.validation')

    <x-card :padding="false">
        <div class="max-w-full overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th class="w-16">{{ __('language.sl') }}</th>
                        <th>{{ __('language.title') }}</th>
                        <th>{{ __('language.status') }}</th>
                        <th class="w-28 text-right">{{ __('language.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($userTypes as $key => $userType)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td class="font-medium text-foreground">{{ $userType->user_type_title }}</td>
                            <td>
                                @if ($userType->is_active == 1)
                                    <x-badge variant="success">{{ __('language.active') }}</x-badge>
                                @else
                                    <x-badge variant="error">{{ __('language.inactive') }}</x-badge>
                                @endif
                            </td>
                            <td>
                                <div class="flex items-center justify-end gap-1.5">
                                    <x-button type="button" variant="soft-primary" size="sm" icon="edit" icon-only
                                        :title="__('language.edit')" data-modal-open="#edit-user_type-{{ $userType->id }}" />
                                    <x-button type="button" variant="soft-danger" size="sm" icon="trash" icon-only
                                        :title="__('language.delete')" class="js-delete-user-type"
                                        data-route="{{ route('user-types.destroy', $userType->uuid) }}" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <x-empty-state icon="users" :title="__('language.empty_data')" />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>

    @include('usermanagement::modal.user-type-create')
    @foreach ($userTypes as $userType)
        @include('usermanagement::modal.user-type-edit')
    @endforeach
@endsection
@push('js')
    <script>
        $(function () {
            'use strict';
            $(document).on('click', '.js-delete-user-type', function () {
                var url = $(this).data('route');
                confirmAction({ title: 'Are you sure?', text: 'This user type will be deleted.', confirm: 'Yes, delete it!' }).then(function (ok) {
                    if (!ok) {
                        return;
                    }
                    $.post(url, { _method: 'DELETE' }).done(function () {
                        window.location.reload();
                    }).fail(function (xhr) {
                        toastr.error((xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong!');
                    });
                });
            });
        });
    </script>
@endpush
