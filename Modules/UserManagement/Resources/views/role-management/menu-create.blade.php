<x-modal id="addmenu" :title="__('language.add_menu')" static>
    <form id="menuForm" class="js-menu-form space-y-5" action="{{ route('role.menu.store') }}" method="POST">
        @csrf
        <x-select name="parentmenu_id" id="add_parentmenu_id" :label="__('language.parent_menu')"
            :options="$menuName->pluck('menu_name', 'id')" :placeholder="__('language.select_one')" />
        <x-input name="menu_name" id="add_menu_name" :label="__('language.menu_name')" required />
    </form>
    <x-slot:footer>
        <x-button type="button" variant="outline" data-modal-close>{{ __('language.close') }}</x-button>
        <x-button form="menuForm">{{ __('language.save') }}</x-button>
    </x-slot:footer>
</x-modal>
