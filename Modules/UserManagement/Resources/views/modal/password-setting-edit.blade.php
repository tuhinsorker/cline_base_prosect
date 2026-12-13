<x-modal id="edit-setting-password-{{ $passwordSetting->id }}" :title="__('language.password_setting')" size="lg" static>
    <form id="edit-setting-password-{{ $passwordSetting->id }}-form" action="{{ route('password-settings.update', $passwordSetting->uuid) }}" method="POST">
        @csrf
        @method('PATCH')
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            @foreach ($fields as $field)
                <x-input :name="$field" :id="'edit-' . $field . '-' . $passwordSetting->id" type="number" min="0" :label="__('language.' . $field)" :value="$passwordSetting->{$field}" />
            @endforeach
        </div>
    </form>
    <x-slot:footer>
        <x-button type="button" variant="outline" data-modal-close>{{ __('language.close') }}</x-button>
        <x-button form="edit-setting-password-{{ $passwordSetting->id }}-form">{{ __('language.update') }}</x-button>
    </x-slot:footer>
</x-modal>
