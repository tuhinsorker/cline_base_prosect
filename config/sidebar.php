<?php

/*
|--------------------------------------------------------------------------
| Backend sidebar
|--------------------------------------------------------------------------
|
| One menu for every account type; App\Support\Sidebar picks what the
| signed-in user may see and resources/views/backend/layouts/partials/sidebar
| draws it. The sidebar only hides links: every page still checks its own
| permission on the route/controller.
|
| An item is either a group heading:  ['heading' => 'Menu']  (hidden when
| nothing under it is visible), or a link / dropdown with these keys:
|   label         text, passed through __()
|   icon          icon name from resources/views/components/icon.blade.php
|   route         route name, or [user_type_id => route name]
|   suffix        appended to the route URL (e.g. '/9' for a status filter)
|   types         user_type_ids that see the item (omitted = everyone)
|   can           permission, or a list of permissions that are all needed
|   canany        list of permissions of which one is enough
|   active        request()->is() patterns that mark the item as current
|   active_routes request()->routeIs() patterns that mark it as current
|   children      sub-items; a group with no visible child is hidden
|
| User types: 1 Super Admin, 2 Admin User. Add new modules' menus here.
|
*/

$office = [1, 2];

return [

    ['heading' => 'Menu'],

    [
        'label'  => 'language.dashboard',
        'icon'   => 'dashboard',
        'types'  => $office,
        'can'    => 'read_dashboard',
        'route'  => 'home',
        'active' => ['dashboard'],
    ],

    ['heading' => 'System'],

    [
        'label'         => 'User Management',
        'icon'          => 'users',
        'types'         => $office,
        'canany'        => ['read_user_list', 'read_role_list', 'read_permission_list', 'read_menu_list', 'read_user_management'],
        'active'        => ['user-list', 'user-edit*', 'role-*', 'permission-*', 'menu-*', 'user-types*', 'password-settings*'],
        'children'      => [
            ['label' => 'language.user_list', 'route' => 'role.user.list', 'can' => 'read_user_list'],
            ['label' => 'language.role_list', 'route' => 'role.list', 'can' => 'read_role_list', 'active_routes' => ['role.list', 'role.add', 'role.edit']],
            ['label' => 'language.permission_list', 'route' => 'role.permission.list', 'can' => 'read_permission_list'],
            ['label' => 'language.menu_list', 'route' => 'role.menu.list', 'can' => 'read_menu_list'],
            ['label' => 'User Types', 'route' => 'user-types.index', 'can' => 'read_user_management'],
            ['label' => 'language.password_setting', 'route' => 'password-settings.index', 'can' => 'read_user_management'],
        ],
    ],

    [
        'label'         => 'language.settings',
        'icon'          => 'settings',
        'types'         => $office,
        'can'           => 'read_setting',
        'active'        => ['applications*', 'currencies*', 'countries*', 'mails*', 'sms*', 'localize*', 'database-backup*', 'activity-log*'],
        'children'      => [
            ['label' => 'language.application', 'route' => 'applications.application', 'can' => 'read_application'],
            ['label' => 'language.currency_list', 'route' => 'currencies.index', 'can' => 'read_currency'],
            ['label' => 'Countries', 'route' => 'countries.index', 'can' => 'read_country'],
            ['label' => 'language.language_list', 'route' => 'setting.localize.languagelist', 'can' => 'read_language_list', 'active' => ['localize/language-list*', 'localize/language/*']],
            ['label' => 'language.language_string_list', 'route' => 'setting.localize.languagestringlist', 'can' => 'read_language_list'],
            ['label' => 'language.mail_setup', 'route' => 'mails.index', 'can' => 'read_mail_setup'],
            ['label' => 'SMS Setup', 'route' => 'sms.index', 'can' => 'read_mail_setup'],
            ['label' => 'Database Backup', 'route' => 'backup.index', 'can' => 'read_database_backup', 'active_routes' => ['backup.*']],
            ['label' => 'language.activity_log', 'route' => 'activity_log', 'can' => 'read_activity_log'],
        ],
    ],

    [
        'label'  => 'Profile',
        'icon'   => 'user-circle',
        'route'  => 'myProfile',
        'active' => ['profile'],
    ],

];
