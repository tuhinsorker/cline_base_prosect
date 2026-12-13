<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Permission\PermissionRegistrar;

/**
 * Settings -> Database Backup: read (see the list, download), create and delete backups,
 * in a "database_backup" menu under Setting in the role form. The office "Admin" role gets
 * all three; Super Admin passes every check anyway. On a new database the roles do not exist
 * yet: AccessControlSeeder gives them these from database/seeders/data.
 */
return new class extends Migration
{
    private array $names = ['read_database_backup', 'create_database_backup', 'delete_database_backup'];

    public function up()
    {
        DB::transaction(function () {
            $setting = DB::table('per_menus')->where('menu_name', 'setting')->whereNull('deleted_at')->value('id');
            $menu = DB::table('per_menus')->where('menu_name', 'database_backup')->whereNull('deleted_at')->value('id')
                ?? DB::table('per_menus')->insertGetId([
                    'uuid' => (string) Str::uuid(),
                    'parentmenu_id' => $setting,
                    'lable' => $setting ? 2 : 1,
                    'menu_name' => 'database_backup',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

            foreach ($this->names as $name) {
                DB::table('permissions')->insertOrIgnore([
                    'name' => $name,
                    'guard_name' => 'web',
                    'per_menu_id' => $menu,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $admin = DB::table('roles')->where('name', 'Admin')->where('guard_name', 'web')->value('id');
            if ($admin) {
                foreach (DB::table('permissions')->where('guard_name', 'web')->whereIn('name', $this->names)->pluck('id') as $id) {
                    DB::table('role_has_permissions')->insertOrIgnore(['role_id' => $admin, 'permission_id' => $id]);
                }
            }
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down()
    {
        DB::transaction(function () {
            $ids = DB::table('permissions')->whereIn('name', $this->names)->pluck('id');
            DB::table('role_has_permissions')->whereIn('permission_id', $ids)->delete();
            DB::table('model_has_permissions')->whereIn('permission_id', $ids)->delete();
            DB::table('permissions')->whereIn('id', $ids)->delete();
            DB::table('per_menus')->where('menu_name', 'database_backup')->delete();
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
