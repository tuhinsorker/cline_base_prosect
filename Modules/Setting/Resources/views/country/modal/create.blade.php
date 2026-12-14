<x-modal id="create-country" :title="__('New Country')" static>
    <form id="create-country-form" action="{{ route('countries.store') }}" method="POST" class="js-country-form space-y-5">
        @csrf
        <x-input name="country_name" :label="__('language.country_name')" required />
        <x-input name="country_code" :label="__('language.country_code')" required />
        <x-radio-group name="is_active" :label="__('language.status')" :options="[1 => __('language.active'), 0 => __('language.inactive')]" :value="1" />
    </form>
    <x-slot:footer>
        <x-button type="button" variant="outline" data-modal-close>{{ __('language.close') }}</x-button>
        <x-button type="reset" variant="ghost" form="create-country-form" id="reset">{{ __('Reset') }}</x-button>
        <x-button form="create-country-form" id="create_submit" class="submit_button">{{ __('language.save') }}</x-button>
    </x-slot:footer>
</x-modal>
