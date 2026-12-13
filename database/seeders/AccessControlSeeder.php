<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsFromJson;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Permission\PermissionRegistrar;

/**
 * Account types, the permission menu tree, permissions and the default roles
 * with exactly the permissions they have on the live system.
 *
 * User types keep their ids (the code checks types 1-7 by number). Menus,
 * permissions and roles are matched by name instead: migrations may already
 * have made some of them (e.g. the country permissions) under other ids.
 * Nothing that exists is changed; only what is missing is added.
 */
class AccessControlSeeder extends Seeder
{
    use SeedsFromJson;

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->seedJson('user_types');

        DB::transaction(function () {
            $menuIds = $this->menus();
            $permissionIds = $this->permissions($menuIds);
            $roleIds = $this->roles();
            $this->rolePermissions($permissionIds, $roleIds);
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    /** @return array<int, int> menu id in the data file => menu id in this database */
    private function menus(): array
    {
        $rows = $this->data('per_menus');
        $map = [];
        $added = 0;

        // Parents first, so a child can point at its parent's id here
        usort($rows, fn ($a, $b) => $a['lable'] <=> $b['lable']);

        foreach ($rows as $row) {
            $existing = DB::table('per_menus')->whereNull('deleted_at')->where('menu_name', $row['menu_name'])->first();
            $id = $existing?->id;
            $parentId = $row['parentmenu_id'] ? ($map[$row['parentmenu_id']] ?? null) : null;

            // A migration may have made this menu before its parent existed (e.g. "country"
            // under "setting" on a new database): put it under its parent. A menu that
            // already has a parent is left where it is.
            if ($existing && !$existing->parentmenu_id && $parentId) {
                DB::table('per_menus')->where('id', $id)->update(['parentmenu_id' => $parentId, 'lable' => $row['lable']]);
            }

            if (!$id) {
                $id = DB::table('per_menus')->insertGetId([
                    'uuid' => (string) Str::uuid(),
                    'parentmenu_id' => $parentId,
                    'lable' => $row['lable'],
                    'menu_name' => $row['menu_name'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $added++;
            }

            $map[$row['id']] = $id;
        }

        $this->report('per_menus', $added, count($rows));

        return $map;
    }

    /** @return array<int, int> permission id in the data file => id in this database */
    private function permissions(array $menuIds): array
    {
        $rows = $this->data('permissions');
        $map = [];
        $added = 0;

        foreach ($rows as $row) {
            $id = DB::table('permissions')->where('name', $row['name'])->where('guard_name', $row['guard_name'])->value('id');

            if (!$id) {
                $id = DB::table('permissions')->insertGetId([
                    'name' => $row['name'],
                    'guard_name' => $row['guard_name'],
                    'per_menu_id' => $row['per_menu_id'] ? ($menuIds[$row['per_menu_id']] ?? null) : null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $added++;
            }

            $map[$row['id']] = $id;
        }

        $this->report('permissions', $added, count($rows));

        return $map;
    }

    /** @return array<int, int> role id in the data file => id in this database */
    private function roles(): array
    {
        $rows = $this->data('roles');
        $map = [];
        $added = 0;

        foreach ($rows as $row) {
            $id = DB::table('roles')->where('name', $row['name'])->where('guard_name', $row['guard_name'])->value('id');

            if (!$id) {
                $id = DB::table('roles')->insertGetId([
                    'name' => $row['name'],
                    'description' => $row['description'],
                    'guard_name' => $row['guard_name'],
                    'set_default' => $row['set_default'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $added++;
            }

            $map[$row['id']] = $id;
        }

        $this->report('roles', $added, count($rows));

        return $map;
    }

    /**
     * Give each role its permissions. Only for roles made just now or still empty:
     * a role an admin has already set up is left exactly as it is.
     */
    private function rolePermissions(array $permissionIds, array $roleIds): void
    {
        $byRole = [];
        foreach ($this->data('role_has_permissions') as $row) {
            $byRole[$row['role_id']][] = $row['permission_id'];
        }

        $added = 0;
        $total = 0;
        foreach ($byRole as $dataRoleId => $dataPermissionIds) {
            $roleId = $roleIds[$dataRoleId] ?? null;
            $total += count($dataPermissionIds);
            if (!$roleId || DB::table('role_has_permissions')->where('role_id', $roleId)->exists()) {
                continue;
            }

            $pairs = [];
            foreach ($dataPermissionIds as $dataPermissionId) {
                $pairs[] = ['role_id' => $roleId, 'permission_id' => $permissionIds[$dataPermissionId]];
            }
            DB::table('role_has_permissions')->insert($pairs);
            $added += count($pairs);
        }

        $this->report('role_has_permissions', $added, $total);
    }

    private function data(string $file): array
    {
        return json_decode(file_get_contents(database_path("seeders/data/$file.json")), true);
    }

    private function report(string $table, int $added, int $total): void
    {
        $this->command?->line(sprintf('  %-22s %5d added, %5d already there', $table, $added, $total - $added));
    }
}
