@extends('backend.layouts.app')
@section('title', __('language.password_setting'))
@section('content')
    @php
        $fields = ['min_length', 'max_lifetime', 'password_complexcity', 'password_history', 'lock_out_duration', 'session_idle_logout_time'];
    @endphp

    <x-page-header :title="__('language.password_setting')">
        @if (count($passwordSettings) < 1)
            <x-slot:actions>
                <x-button type="button" size="sm" icon="plus" data-modal-open="#create-password-setting">{{ __('language.add_password_setting') }}</x-button>
            </x-slot:actions>
        @endif
    </x-page-header>

    @include('backend.layouts.common.validation')

    <x-card :padding="false">
        <div class="max-w-full overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('language.sl') }}</th>
                        @foreach ($fields as $field)
                            <th>{{ __('language.' . $field) }}</th>
                        @endforeach
                        <th class="text-right">{{ __('language.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($passwordSettings as $key => $passwordSetting)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            @foreach ($fields as $field)
                                <td>{{ $passwordSetting->{$field} }}</td>
                            @endforeach
                            <td class="text-right">
                                <x-button type="button" variant="soft-primary" size="sm" icon="edit" icon-only
                                    :title="__('language.edit')" data-modal-open="#edit-setting-password-{{ $passwordSetting->id }}" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($fields) + 2 }}">
                                <x-empty-state icon="lock" :title="__('language.empty_data')" />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>

    @if (count($passwordSettings) < 1)
        @include('usermanagement::modal.password-setting-create')
    @endif
    @foreach ($passwordSettings as $passwordSetting)
        @include('usermanagement::modal.password-setting-edit')
    @endforeach
@endsection
