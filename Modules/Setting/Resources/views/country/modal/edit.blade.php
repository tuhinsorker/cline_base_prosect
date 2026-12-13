<x-modal id="update-country-{{ $country->id }}" :title="__('Edit Country')" static>
    <form id="update-country-form-{{ $country->id }}" action="{{ route('countries.update', $country->uuid) }}" method="POST" class="space-y-5">
        @method('PATCH')
        @csrf
        <x-input name="country_name" id="country_name_{{ $country->id }}" :label="__('language.country_name')" :value="$country->country_name" required />
        <x-input name="country_code" id="country_code_{{ $country->id }}" :label="__('language.country_code')" :value="$country->country_code" required />
        <x-radio-group name="is_active" :label="__('language.status')" :options="[1 => __('language.active'), 0 => __('language.inactive')]" :value="$country->is_active" />
    </form>
    <x-slot:footer>
        <x-button type="button" variant="outline" data-modal-close>{{ __('language.close') }}</x-button>
        <x-button form="update-country-form-{{ $country->id }}">{{ __('language.update') }}</x-button>
    </x-slot:footer>
</x-modal>
