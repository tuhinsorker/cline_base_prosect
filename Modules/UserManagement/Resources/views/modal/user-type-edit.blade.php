<x-modal id="edit-user_type-{{ $userType->id }}" :title="__('Edit User Type')" static>
    <form id="edit-user-type-form-{{ $userType->id }}" class="space-y-5" action="{{ route('user-types.update', $userType->uuid) }}" method="POST">
        @csrf
        @method('PATCH')
        <x-input name="user_type_title" :id="'edit_user_type_title_' . $userType->id" :label="__('language.user_type_title')" :value="$userType->user_type_title" required />
        <x-radio-group name="is_active" :label="__('language.status')" :options="[1 => __('language.active'), 0 => __('language.inactive')]" :value="$userType->is_active" />
    </form>
    <x-slot:footer>
        <x-button type="button" variant="outline" data-modal-close>{{ __('language.close') }}</x-button>
        <x-button :form="'edit-user-type-form-' . $userType->id">{{ __('language.update') }}</x-button>
    </x-slot:footer>
</x-modal>
