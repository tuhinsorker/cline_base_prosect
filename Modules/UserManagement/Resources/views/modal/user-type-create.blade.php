<x-modal id="create-user-type" :title="__('Add User Type')" static>
    <form id="create-user-type-form" class="space-y-5" action="{{ route('user-types.store') }}" method="POST">
        @csrf
        <x-input name="user_type_title" id="create_user_type_title" :label="__('language.user_type_title')" required />
        <x-radio-group name="is_active" :label="__('language.status')" :options="[1 => __('language.active'), 0 => __('language.inactive')]" :value="1" />
    </form>
    <x-slot:footer>
        <x-button type="button" variant="outline" data-modal-close>{{ __('language.close') }}</x-button>
        <x-button form="create-user-type-form">{{ __('language.save') }}</x-button>
    </x-slot:footer>
</x-modal>
