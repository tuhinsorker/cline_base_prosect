{{-- One edit modal for every row: the edit button's data-* fills it (see country/index) --}}
<x-modal id="update-country" :title="__('Edit Country')" static>
    <form id="update-country-form" method="POST" class="js-country-form space-y-5">
        @method('PATCH')
        @csrf
        <x-input name="country_name" id="edit_country_name" :label="__('language.country_name')" required />
        <x-input name="country_code" id="edit_country_code" :label="__('language.country_code')" required />
        <x-radio-group name="is_active" :label="__('language.status')" :options="[1 => __('language.active'), 0 => __('language.inactive')]" :value="1" />
    </form>
    <x-slot:footer>
        <x-button type="button" variant="outline" data-modal-close>{{ __('language.close') }}</x-button>
        <x-button form="update-country-form">{{ __('language.update') }}</x-button>
    </x-slot:footer>
</x-modal>
