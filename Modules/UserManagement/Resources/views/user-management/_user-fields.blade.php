{{--
    Fields shared by the add and edit user forms.
    Expects $roleList; $user is null on add.
--}}
@php
    $user = $user ?? null;
    $p = $user ? 'edit_' : ''; // ids differ from the add form, which stays on the page
@endphp
<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <x-input name="full_name" :id="$p . 'full_name'" :label="__('language.full_name')" :value="$user?->full_name" required class="sm:col-span-2" />
    <x-input name="email" :id="$p . 'email'" type="email" :label="__('language.email')" :value="$user?->email" required />
    <x-input name="contact_no" :id="$p . 'contact_no'" :label="__('language.mobile')" :value="$user?->contact" required />

    <x-select name="role_id[]" :id="$p . 'role_id'" :label="__('language.role')" multiple required class="sm:col-span-2"
        :options="$roleList->pluck('name', 'id')" :selected="$user?->userRole->pluck('id')->all() ?? []"
        data-placeholder="{{ __('language.select_one') }}" />

    <x-select name="user_type_id" :id="$p . 'user_type_id'" :label="__('language.user_type')" required
        :options="[1 => __('language.admin'), 2 => __('language.staff')]" :selected="$user?->user_type_id ?? 2" />
    <x-select name="status" :id="$p . 'status'" :label="__('language.status')" required
        :options="[1 => __('language.active'), 0 => __('language.inactive')]" :selected="$user?->is_active ?? 1" />

    <x-input name="password" :id="$p . 'password'" type="password" :label="__('language.password')" :required="!$user" autocomplete="new-password" />
    <x-input name="profile_image" :id="$p . 'profile_image'" type="file" :label="__('language.profile_image')" accept="image/*" />
</div>
