<x-modal id="addPermission" :title="__('language.add_permission')" static>
    <form id="addPermissionForm" class="space-y-5" action="{{ route('role.permission.store') }}" method="POST">
        @csrf
        <x-select name="per_menu_id" :label="__('language.menu_name')" required
            :options="$perMenu->pluck('menu_name', 'id')" :placeholder="__('language.select_one')" />
        <x-input name="name" :label="__('language.permission_name')" placeholder="read_patient_list" required />
    </form>
    <x-slot:footer>
        <x-button type="button" variant="outline" data-modal-close>{{ __('language.close') }}</x-button>
        <x-button form="addPermissionForm" id="create_submit">{{ __('language.save') }}</x-button>
    </x-slot:footer>
</x-modal>
