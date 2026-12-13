{{-- Loaded into #editMenuData on the menu list --}}
<form id="editMenuForm" class="js-menu-form space-y-5" action="{{ route('role.menu.update', $data->uuid) }}" method="POST">
    @csrf
    <x-select name="parentmenu_id" id="edit_parentmenu_id" :label="__('language.parent_menu')"
        :options="$menuName->pluck('menu_name', 'id')" :selected="$data->parentmenu_id" :placeholder="__('language.select_one')" />
    <x-input name="menu_name" id="edit_menu_name" :label="__('language.menu_name')" :value="$data->menu_name" required />

    <div class="-mx-5 !mt-6 -mb-5 flex justify-end gap-3 border-t border-gray-100 px-5 py-4 sm:-mx-6 sm:px-6 dark:border-gray-800">
        <x-button type="button" variant="outline" data-modal-close>{{ __('language.close') }}</x-button>
        <x-button>{{ __('language.update') }}</x-button>
    </div>
</form>
