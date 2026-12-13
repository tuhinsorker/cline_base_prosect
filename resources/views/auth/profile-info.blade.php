@extends('backend.layouts.app')
@section('title', __('language.profile'))
@section('content')
    @php
        $user = Auth::user();
        $avatar = userAvatar($user);
        $phone = $user->contact;
        $notAdded = '<span class="italic text-muted-foreground">' . e(__('language.not_added')) . '</span>';
    @endphp

    <x-page-header :title="__('language.profile')" :breadcrumbs="[['label' => __('language.profile')]]" />

    <div x-data="{ tab: location.hash === '#password' ? 'password' : 'personal' }" class="space-y-6">
        {{-- Who you are, at a glance --}}
        <div class="card">
            <div class="flex flex-col items-center gap-5 p-5 sm:flex-row sm:p-6">
                <form id="pfPhotoForm" method="POST" action="{{ route('profile_image.update', $user->id) }}"
                    enctype="multipart/form-data" class="relative size-24 shrink-0">
                    @csrf
                    <img src="{{ $avatar }}" alt="{{ __('language.profile_picture') }}" id="pfPhotoPreview"
                        class="size-24 rounded-full border border-gray-200 object-cover dark:border-gray-800">
                    <label for="pfPhotoInput" tabindex="0" title="{{ __('language.change_photo') }}"
                        class="js-photo-btn absolute right-0 bottom-0 flex size-8 cursor-pointer items-center justify-center rounded-full border-2 border-background bg-primary text-primary-foreground shadow-theme-xs hover:bg-primary/90">
                        <x-icon name="photo" class="size-4" />
                        <span class="sr-only">{{ __('language.change_photo') }}</span>
                    </label>
                    <input type="file" id="pfPhotoInput" name="profile_image" class="hidden"
                        accept="image/png, image/jpeg, image/webp" data-max-bytes="{{ 2 * 1024 * 1024 }}"
                        data-too-big="{{ __('language.profile_photo_too_big') }}">
                    <div class="js-photo-loading absolute inset-0 hidden items-center justify-center rounded-full bg-black/50">
                        <span class="spinner"></span>
                    </div>
                </form>

                <div class="min-w-0 flex-1 text-center sm:text-left">
                    <h2 class="js-profile-name mb-2 text-xl font-semibold text-foreground">{{ $user->full_name }}</h2>
                    <div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-2 text-sm text-gray-500 sm:justify-start dark:text-gray-400">
                        <x-badge variant="brand">{{ user_type($user->user_type_id) }}</x-badge>
                        <span class="inline-flex items-center gap-1.5"><x-icon name="mail" class="size-4" /><span class="js-profile-email">{{ $user->email }}</span></span>
                        <span class="js-profile-phone-wrap items-center gap-1.5 {{ $phone ? 'inline-flex' : 'hidden' }}">
                            <x-icon name="chat" class="size-4" /><span class="js-profile-phone">{{ $phone }}</span>
                        </span>
                    </div>
                    <p class="mt-3 inline-flex items-center gap-1.5 text-xs text-muted-foreground">
                        <x-icon name="calendar" class="size-4" />{{ __('language.member_since', ['date' => $user->created_at?->format('M Y')]) }}
                    </p>
                    <p class="mt-1 text-xs text-muted-foreground">{{ __('language.change_photo') }}: {{ __('language.profile_photo_hint') }}</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Sections --}}
            <div class="lg:col-span-3">
                <div class="card p-2" role="tablist" aria-orientation="vertical">
                    @foreach (['personal' => ['user', __('language.personal_info')], 'password' => ['lock', __('language.change_password')]] as $key => [$icon, $label])
                        <button type="button" id="tab-{{ $key }}" role="tab" aria-controls="pane-{{ $key }}"
                            @click="tab = '{{ $key }}'; history.replaceState(null, '', '#{{ $key }}')" :aria-selected="tab === '{{ $key }}'"
                            :class="tab === '{{ $key }}' ? 'bg-accent font-medium text-foreground' : 'text-muted-foreground hover:bg-accent hover:text-foreground'"
                            class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left text-sm font-medium">
                            <x-icon :name="$icon" class="size-5" />{{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-9">
                {{-- Personal info: view, or edit in place --}}
                <div id="pane-personal" role="tabpanel" aria-labelledby="tab-personal" x-show="tab === 'personal'" class="card">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title">{{ __('language.personal_info') }}</h3>
                            <p class="card-subtitle">{{ __('language.personal_info_hint') }}</p>
                        </div>
                        <x-button variant="outline" size="sm" type="button" icon="edit" class="js-edit-start">{{ __('language.edit') }}</x-button>
                    </div>

                    <div class="card-body js-profile-view">
                        <dl class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <dt class="mb-1 text-xs text-muted-foreground">{{ __('language.name') }}</dt>
                                <dd class="js-profile-name text-sm font-medium text-foreground">{{ $user->full_name }}</dd>
                            </div>
                            <div>
                                <dt class="mb-1 text-xs text-muted-foreground">{{ __('language.email') }}</dt>
                                <dd class="js-profile-email text-sm font-medium text-foreground">{{ $user->email }}</dd>
                            </div>
                            <div>
                                <dt class="mb-1 text-xs text-muted-foreground">{{ __('language.phone') }}</dt>
                                <dd class="js-profile-phone-view text-sm font-medium text-foreground" data-empty="{{ $notAdded }}">{!! $phone ? e($phone) : $notAdded !!}</dd>
                            </div>
                            <div>
                                <dt class="mb-1 text-xs text-muted-foreground">{{ __('language.role') }}</dt>
                                <dd class="text-sm font-medium text-foreground">{{ user_type($user->user_type_id) }}</dd>
                            </div>
                        </dl>
                    </div>

                    <form class="card-body js-profile-edit hidden" id="profileEditForm" action="{{ route('profile.update') }}" method="POST" novalidate>
                        @csrf
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <x-input name="full_name" id="pf_full_name" class="js-field" :label="__('language.name')" :value="$user->full_name" maxlength="255" required />
                            <x-input name="email" id="pf_email" type="email" class="js-field" :label="__('language.email')" :value="$user->email" maxlength="255" required />
                            <x-input name="contact_no" id="pf_contact_no" type="tel" class="js-field" :label="__('language.phone')" :value="$phone" maxlength="20" placeholder="01XXXXXXXXX" />
                        </div>
                        <div class="mt-6 flex justify-end gap-3">
                            <x-button variant="outline" type="button" class="js-edit-cancel">{{ __('language.cancel') }}</x-button>
                            <button type="submit" class="btn btn-primary">
                                <span class="js-submit-label inline-flex items-center gap-2"><x-icon name="check" class="size-5" />{{ __('language.save_change') }}</span>
                                <span class="js-submit-loading hidden items-center gap-2"><span class="spinner"></span>{{ __('language.please_wait') }}</span>
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Password --}}
                <div id="pane-password" role="tabpanel" aria-labelledby="tab-password" x-show="tab === 'password'" x-cloak class="card">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title">{{ __('language.change_password') }}</h3>
                            <p class="card-subtitle">{{ __('language.security_hint') }}</p>
                        </div>
                    </div>
                    <form id="pfPasswordForm" class="card-body" action="{{ route('profile.changePassword') }}" method="POST" novalidate
                        data-match="{{ __('language.passwords_match') }}" data-mismatch="{{ __('language.passwords_dont_match') }}">
                        @csrf
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <x-input name="current_password" id="pf_current_password" type="password" class="js-field sm:col-span-2" :label="__('language.current_password')" required autocomplete="current-password" />
                            <x-input name="password" id="pf_password" type="password" class="js-field" :label="__('language.new_password')" :hint="__('language.password_hint')" required minlength="6" autocomplete="new-password" />
                            <div>
                                <x-input name="password_confirmation" id="pf_password_confirm" type="password" class="js-field" :label="__('language.confirm_password')" required autocomplete="new-password" />
                                <p class="js-password-match mt-1.5 text-xs"></p>
                            </div>
                        </div>
                        <div class="mt-6 flex justify-end">
                            <button type="submit" class="btn btn-primary">
                                <span class="js-submit-label inline-flex items-center gap-2"><x-icon name="key" class="size-5" />{{ __('language.save_change') }}</span>
                                <span class="js-submit-loading hidden items-center gap-2"><span class="spinner"></span>{{ __('language.please_wait') }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        /* My Profile: photo upload, edit personal info in place, change password (all AJAX, JSON replies). */
        $(function () {
            'use strict';

            function setSaving($form, saving) {
                $form.find('button[type="submit"]').prop('disabled', saving);
                $form.find('.js-submit-label').toggleClass('hidden', saving).toggleClass('inline-flex', !saving);
                $form.find('.js-submit-loading').toggleClass('hidden', !saving).toggleClass('inline-flex', saving);
            }

            function clearErrors($form) {
                $form.find('.is-invalid').removeClass('is-invalid');
                $form.find('.js-field .form-error').text('');
            }

            function showError($form, field, message) {
                var $input = $form.find('[name="' + field + '"]').addClass('is-invalid');
                $input.closest('.js-field').find('.form-error').text(message);
            }

            // Laravel 422: { errors: { field: [msg] } } or this app's { field, message }
            function showResponseErrors($form, xhr) {
                var data = xhr.responseJSON || {};
                if (data.errors) {
                    $.each(data.errors, function (field, messages) { showError($form, field, messages[0]); });
                } else if (data.field) {
                    showError($form, data.field, data.message);
                } else {
                    toastr.error(data.message || 'Something went wrong.');
                    return;
                }
                $form.find('.is-invalid').first().trigger('focus');
            }

            // ---- Profile photo ----------------------------------------------
            var $photoForm = $('#pfPhotoForm');
            var $photoInput = $('#pfPhotoInput');
            var $photo = $('#pfPhotoPreview');
            var $photoLoading = $photoForm.find('.js-photo-loading');

            $photoForm.find('.js-photo-btn').on('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    $photoInput.trigger('click');
                }
            });

            $photoInput.on('change', function () {
                var file = this.files && this.files[0];
                if (!file) {
                    return;
                }
                if (file.size > Number($photoInput.data('max-bytes'))) {
                    toastr.error($photoInput.data('too-big'));
                    $photoInput.val('');
                    return;
                }

                var previous = $photo.attr('src');
                $photo.attr('src', URL.createObjectURL(file));
                $photoLoading.removeClass('hidden').addClass('flex');

                $.ajax({
                    type: 'POST',
                    url: $photoForm.attr('action'),
                    data: new FormData($photoForm[0]),
                    cache: false,
                    contentType: false,
                    processData: false,
                    headers: { Accept: 'application/json' },
                }).done(function (data) {
                    toastr.success(data.message);
                    if (data.url) {
                        // Keep the header avatar in step without a reload.
                        $('img').filter(function () { return $(this).attr('src') === previous; }).attr('src', data.url);
                    }
                }).fail(function (xhr) {
                    $photo.attr('src', previous);
                    var errors = xhr.responseJSON && xhr.responseJSON.errors;
                    toastr.error(errors && errors.profile_image ? errors.profile_image[0]
                        : ((xhr.responseJSON && xhr.responseJSON.message) || 'The photo could not be updated.'));
                }).always(function () {
                    $photoLoading.addClass('hidden').removeClass('flex');
                    $photoInput.val('');
                });
            });

            // ---- Personal info: edit in place -------------------------------
            var $editForm = $('#profileEditForm');
            var $view = $('.js-profile-view');
            var $editStart = $('.js-edit-start');

            function startEdit() {
                $('#tab-personal').trigger('click');
                $view.addClass('hidden');
                $editForm.removeClass('hidden');
                $editStart.addClass('hidden');
                setTimeout(function () { $editForm.find('input:visible').first().trigger('focus'); });
            }

            function stopEdit() {
                clearErrors($editForm);
                $editForm.addClass('hidden')[0].reset();
                $view.removeClass('hidden');
                $editStart.removeClass('hidden');
            }

            $editStart.on('click', startEdit);
            $editForm.find('.js-edit-cancel').on('click', stopEdit);
            if (new URLSearchParams(window.location.search).get('edit')) {
                startEdit();
            }

            $editForm.on('submit', function (e) {
                e.preventDefault();
                clearErrors($editForm);
                setSaving($editForm, true);

                $.ajax({
                    type: 'POST',
                    url: $editForm.attr('action'),
                    data: $editForm.serialize(),
                    dataType: 'json',
                    headers: { Accept: 'application/json' },
                }).done(function (data) {
                    var user = data.user || {};
                    $('.js-profile-name').text(user.full_name);
                    $('.js-profile-email').text(user.email);
                    $('.js-profile-phone').text(user.contact || '');
                    $('.js-profile-phone-wrap').toggleClass('hidden', !user.contact).toggleClass('inline-flex', !!user.contact);
                    var $phoneView = $('.js-profile-phone-view');
                    if (user.contact) {
                        $phoneView.text(user.contact);
                    } else {
                        $phoneView.html($phoneView.data('empty'));
                    }
                    // The edit inputs now hold the saved values, so Cancel won't undo them.
                    $editForm.find('input').each(function () { this.defaultValue = this.value; });
                    stopEdit();
                    toastr.success(data.message);
                }).fail(function (xhr) {
                    showResponseErrors($editForm, xhr);
                }).always(function () {
                    setSaving($editForm, false);
                });
            });

            // ---- Password ---------------------------------------------------
            var $passwordForm = $('#pfPasswordForm');
            var $newPassword = $('#pf_password');
            var $confirmPassword = $('#pf_password_confirm');
            var $match = $passwordForm.find('.js-password-match');

            function showMatch() {
                if (!$confirmPassword.val()) {
                    $match.text('').removeClass('text-green-600 text-red-500');
                    return;
                }
                var same = $confirmPassword.val() === $newPassword.val();
                $match.text(same ? $passwordForm.data('match') : $passwordForm.data('mismatch'))
                    .toggleClass('text-green-600', same)
                    .toggleClass('text-red-500', !same);
            }

            $newPassword.add($confirmPassword).on('input', showMatch);

            $passwordForm.on('submit', function (e) {
                e.preventDefault();
                clearErrors($passwordForm);
                setSaving($passwordForm, true);

                $.ajax({
                    type: 'POST',
                    url: $passwordForm.attr('action'),
                    data: $passwordForm.serialize(),
                    dataType: 'json',
                    headers: { Accept: 'application/json' },
                }).done(function (data) {
                    $passwordForm[0].reset();
                    showMatch();
                    toastr.success(data.message);
                }).fail(function (xhr) {
                    showResponseErrors($passwordForm, xhr);
                }).always(function () {
                    setSaving($passwordForm, false);
                });
            });
        });
    </script>
@endpush
