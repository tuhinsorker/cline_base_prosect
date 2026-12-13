{{-- Loaded into #roleModal .modal-content on the role list --}}
<div class="flex items-center justify-between gap-4 border-b border-gray-100 px-5 py-4 sm:px-6 dark:border-gray-800">
    <h3 id="roleModalLabel" class="text-lg font-semibold text-foreground">
        {{ $role ? __('language.edit_role') . ': ' . $role->name : __('language.create_role') }}
    </h3>
    <button type="button" class="js-role-modal-close flex size-9 items-center justify-center rounded-full text-gray-400 hover:bg-gray-100 hover:text-gray-700 dark:hover:bg-white/5 dark:hover:text-gray-200" aria-label="{{ __('language.close') }}">
        <x-icon name="x" class="size-5" />
    </button>
</div>
@include('usermanagement::role-management._role-form', ['inModal' => true])
