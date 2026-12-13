<x-modal id="addLanguage" :title="__('language.language_add')" size="md" static>
    <form id="leadForm" action="{{ route('setting.localize.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        <input type="hidden" id="langNameText" name="langname">
        <div>
            <label for="langName" class="form-label">{{ __('language.language_name') }}<span class="text-red-500"> *</span></label>
            <select id="langName" class="form-select select2" required>
                <option value="" selected disabled>{{ __('language.select_one') }}</option>
                @foreach ($langList_DB as $value)
                    <option value="{{ $value->value }}">{{ $value->name }}</option>
                @endforeach
            </select>
            @error('langname')<span class="form-error">{{ $message }}</span>@enderror
        </div>
        <x-input name="value" id="langCode" :label="__('language.language_code')" readonly :placeholder="__('language.language_code')" />
    </form>
    <x-slot:footer>
        <x-button variant="outline" type="button" data-modal-close>{{ __('language.close') }}</x-button>
        <x-button form="leadForm" class="submit_button">{{ __('language.submit') }}</x-button>
    </x-slot:footer>
</x-modal>
