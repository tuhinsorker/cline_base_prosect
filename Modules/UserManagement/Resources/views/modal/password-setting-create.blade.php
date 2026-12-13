<x-modal id="create-password-setting" :title="__('language.add_password_setting')" size="lg" static>
    <form id="create-password-setting-form" action="{{ route('password-settings.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            @foreach ($fields as $field)
                <x-input :name="$field" :id="'create-' . $field" type="number" min="0" :label="__('language.' . $field)" />
            @endforeach
        </div>
    </form>
    <x-slot:footer>
        <x-button type="button" variant="outline" data-modal-close>{{ __('language.close') }}</x-button>
        <x-button form="create-password-setting-form">{{ __('language.save') }}</x-button>
    </x-slot:footer>
</x-modal>
