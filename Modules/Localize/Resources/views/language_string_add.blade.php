<x-modal id="addLanguageString" :title="__('language.language_string_add')" size="md" static>
    <form id="leadForm" action="{{ route('setting.localize.storelanstring') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <x-input name="key" id="string_name" :label="__('language.string_name')" placeholder="String Name" required />
    </form>
    <x-slot:footer>
        <x-button variant="outline" type="button" data-modal-close>{{ __('language.close') }}</x-button>
        <x-button form="leadForm" id="create_submit">{{ __('language.submit') }}</x-button>
    </x-slot:footer>
</x-modal>
