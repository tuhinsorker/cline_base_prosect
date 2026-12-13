<?php

namespace Modules\UserManagement\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use Modules\UserManagement\Entities\PerMenu;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Modules\UserManagement\Http\DataTables\MenuListDataTable;
use Modules\UserManagement\Http\DataTables\RoleListDataTable;
use Modules\UserManagement\Http\DataTables\PermissionListDataTable;
use Modules\UserManagement\Support\ProtectedRoles;

class RoleManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:read_role_list')->only('roleList');
        $this->middleware('permission:create_role_list')->only(['roleCreate', 'roleStore']);
        $this->middleware('permission:update_role_list')->only(['roleEdit', 'roleUpdate']);
        $this->middleware('permission:delete_role_list')->only('roleDelete');

        // Menus and permission names are referenced from code, so changing them
        // can lock features out. Keep these screens for the Super Admin only.
        $this->middleware('role:' . ProtectedRoles::SUPER_ADMIN)->only([
            'menuList', 'menuStore', 'menuEdit', 'menuUpdate', 'menuDelete',
            'permissionList', 'permissionStore', 'permissionDelete',
        ]);

        $this->middleware('permission:read_menu_list')->only('menuList');
        $this->middleware('permission:create_menu_list')->only('menuStore');
        $this->middleware('permission:update_menu_list')->only(['menuEdit', 'menuUpdate']);
        $this->middleware('permission:delete_menu_list')->only('menuDelete');

        $this->middleware('permission:read_permission_list')->only('permissionList');
        $this->middleware('permission:create_permission_list')->only('permissionStore');
        $this->middleware('permission:delete_permission_list')->only('permissionDelete');
    }

    //role list
    public function roleList(RoleListDataTable $dataTable){
        return $dataTable->render('usermanagement::role-management.role-list');
    }

    //role add
    public function roleCreate(Request $request){
        return $this->roleFormView($request, null, [
            'permissionGroups' => $this->permissionGroups(),
            'copySources' => $this->copySources(),
            'selected' => [],
        ]);
    }

    //role store
    public function roleStore(Request $request){
        $validated = $request->validate($this->roleRules(), $this->roleMessages());

        DB::transaction(function () use ($validated) {
            $role = Role::create([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'guard_name' => 'web',
            ]);
            $role->syncPermissions(array_map('intval', (array) $validated['permission'])); // ids as ints: Spatie reads strings as names
        });

        return $this->roleSaved($request, __('language.role_created_successfully'));
    }

    //role edit
    public function roleEdit(Request $request, Role $role){
        if ($role->name === ProtectedRoles::SUPER_ADMIN) {
            return $this->superAdminLocked($request);
        }

        return $this->roleFormView($request, $role, [
            'isProtected' => ProtectedRoles::contains($role->name),
            'permissionGroups' => $this->permissionGroups(),
            'copySources' => $this->copySources($role->id),
            'selected' => $role->permissions->pluck('id')->all(),
        ]);
    }

    //role update
    public function roleUpdate(Request $request){
        $role = Role::findOrFail($request->role_id);

        if ($role->name === ProtectedRoles::SUPER_ADMIN) {
            return $this->superAdminLocked($request);
        }

        // Code checks protected roles by name, so their names stay fixed.
        if (ProtectedRoles::contains($role->name)) {
            $request->merge(['name' => $role->name]);
        }

        $validated = $request->validate($this->roleRules($role), $this->roleMessages());

        DB::transaction(function () use ($role, $validated) {
            $role->update([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
            ]);
            $role->syncPermissions(array_map('intval', (array) $validated['permission'])); // ids as ints: Spatie reads strings as names
        });

        return $this->roleSaved($request, __('language.role_updated_successfully'));
    }

    /**
     * The role list opens the form in a modal over AJAX; a direct visit gets the full page.
     */
    private function roleFormView(Request $request, ?Role $role, array $data)
    {
        $data['role'] = $role;

        if ($request->ajax()) {
            return view('usermanagement::role-management._role-modal', $data);
        }

        return view('usermanagement::role-management.' . ($role ? 'role-edit' : 'role-add'), $data);
    }

    private function roleSaved(Request $request, string $message)
    {
        if ($request->expectsJson()) {
            return response()->json(['status' => 'success', 'message' => $message, 'redirect' => route('role.list')]);
        }

        return redirect()->route('role.list')->with('success', $message);
    }

    private function superAdminLocked(Request $request)
    {
        $message = __('language.super_admin_role_locked');

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['status' => 'error', 'message' => $message], 403);
        }

        return redirect()->route('role.list')->with('fail', $message);
    }


    //role delete
    public function roleDelete(Request $request)
    {
        $role = Role::findOrFail($request->id);

        if (ProtectedRoles::contains($role->name)) {
            return response()->json(['status' => 'error', 'message' => __('language.role_cannot_be_deleted')], 403);
        }

        $userCount = $role->users()->count();
        if ($userCount > 0) {
            return response()->json([
                'status' => 'error',
                'message' => __('language.role_has_users', ['count' => $userCount]),
            ], 422);
        }

        $role->permissions()->detach();
        $role->delete();
        return response()->json(['status' => 'success', 'message' => __('language.role_deleted_successfully')]);
    }

    private function roleRules(?Role $role = null): array
    {
        return [
            'name' => [
                'required', 'string', 'max:100',
                Rule::unique('roles', 'name')->where('guard_name', 'web')->ignore($role?->id),
            ],
            'description' => 'nullable|string|max:255',
            'permission' => 'required|array|min:1',
            'permission.*' => 'integer|exists:permissions,id',
        ];
    }

    private function roleMessages(): array
    {
        return [
            'name.unique' => __('language.role_name_taken'),
            'permission.required' => __('language.select_at_least_one_permission'),
        ];
    }

    /**
     * Top-level menus, each with its own row and every descendant row flattened
     * underneath, in the order the menus were seeded.
     */
    private function permissionGroups(): Collection
    {
        $menus = PerMenu::withoutGlobalScope('sortByLatest')
            ->with('permission')
            ->orderBy('id')
            ->get();
        $childrenOf = $menus->groupBy(fn (PerMenu $menu) => (int) $menu->parentmenu_id);

        return $childrenOf->get(0, collect())->map(fn (PerMenu $menu) => [
            'key' => $menu->menu_name,
            'label' => __('language.' . $menu->menu_name),
            'rows' => $this->menuRows($menu, $childrenOf, []),
        ]);
    }

    private function menuRows(PerMenu $menu, Collection $childrenOf, array $parents): array
    {
        $label = __('language.' . $menu->menu_name);
        $permissions = $menu->permission->sortBy('id');

        $actions = [];
        foreach (PerMenu::ACTIONS as $action) {
            $actions[$action] = $permissions->firstWhere('name', "{$action}_{$menu->menu_name}");
        }
        $matchedIds = collect($actions)->filter()->pluck('id');

        $rows = [[
            'label' => $label,
            'parents' => $parents,
            'depth' => count($parents),
            'actions' => $actions,
            // Permissions added by hand that don't follow the {action}_{menu} naming.
            'extra' => $permissions->whereNotIn('id', $matchedIds)->values(),
        ]];

        foreach ($childrenOf->get($menu->id, []) as $child) {
            array_push($rows, ...$this->menuRows($child, $childrenOf, [...$parents, $label]));
        }

        return $rows;
    }

    /**
     * Other roles whose permissions can be copied into the form, keyed by role id.
     */
    private function copySources(?int $exceptRoleId = null): Collection
    {
        return Role::with('permissions:id')
            ->where('name', '!=', ProtectedRoles::SUPER_ADMIN)
            ->when($exceptRoleId, fn ($query) => $query->whereKeyNot($exceptRoleId))
            ->orderBy('name')
            ->get()
            ->map(fn (Role $role) => [
                'id' => $role->id,
                'name' => $role->name,
                'permissions' => $role->permissions->pluck('id'),
            ])
            ->values();
    }

    //menu list
    public function menuList(MenuListDataTable $dataTable){

        $menuName = PerMenu::all();
        return $dataTable->render('usermanagement::role-management.menu-list' , compact('menuName'));
    }

    //menu create
    public function menuStore(Request $request){
        $validated = $request->validate([
            'menu_name' => 'required',
            'parentmenu_id' => '',
        ]);
        if (!empty($request->parentmenu_id)) {
           $menuDetail = PerMenu::findOrFail($request->parentmenu_id);
           $validated['lable'] = (int)$menuDetail->lable + 1;
        } else {
            $validated['lable'] = 1;
            $validated['parentmenu_id'] = null;
        }

        PerMenu::create($validated);
        return response()->json(['status' => 'success', 'message' => 'Menu Create Successfully']);
    }

    //menu edit
    public function menuEdit($id){
        $data = PerMenu::where('id',$id)->first();
        $menuName = PerMenu::all();
        return response()->view('usermanagement::role-management.menu-edit',compact('data','menuName'));
    }

    //menu update
    public function menuUpdate(Request $request,PerMenu $menupermission){
        $validated = $request->validate([
            'menu_name' => 'required',
            'parentmenu_id' => '',
        ]);

        if (!empty($request->parentmenu_id)) {
           $menuDetail = PerMenu::findOrFail($request->parentmenu_id);
           $validated['lable'] = (int)$menuDetail->lable + 1;
        } else {
            $validated['lable'] = 1;
            $validated['parentmenu_id'] = null;
        }

        $menupermission->update($validated);
        return response()->json(['status' => 'success', 'message' => 'Menu Updated Successfully']);
    }

    //menu delete
    public function menuDelete(Request $request)
    {
        $menu = PerMenu::findOrFail($request->id);

        DB::transaction(fn () => $this->deleteMenuTree($menu));
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return response()->json(['status' => 'success', 'message' => 'Menu Deleted Successfully']);
    }

    private function deleteMenuTree(PerMenu $menu): void
    {
        foreach (PerMenu::where('parentmenu_id', $menu->id)->get() as $child) {
            $this->deleteMenuTree($child);
        }

        // Delete one by one so Spatie's model events run.
        $menu->permission()->get()->each->delete();
        $menu->delete();
    }

    //permission list
    public function permissionList(PermissionListDataTable $dataTable){
        $perMenu = PerMenu::all();
        return $dataTable->render('usermanagement::role-management.permission-list',compact('perMenu'));
    }

    //permissionStore
    public function permissionStore(Request $request){
        $validated = $request->validate([
            'name' => 'required|unique:permissions,name',
            'per_menu_id' => 'required|exists:per_menus,id',
        ]);
        Permission::create($validated + ['guard_name' => 'web']);
        return response()->json(['status' => 'success', 'message' => 'Permission Create Successfully']);
    }

    //permission delete
    public function permissionDelete(Request $request)
    {
        $id = $request->id;
        $permission = Permission::findOrFail($id);
        $permission->delete();
        return response()->json(['status' => 'success', 'message' => 'Permission Deleted Successfully']);
    }
}
