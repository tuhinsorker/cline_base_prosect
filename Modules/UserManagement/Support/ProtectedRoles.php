<?php

namespace Modules\UserManagement\Support;

use Spatie\Permission\Models\Role;

class ProtectedRoles
{
    public const SUPER_ADMIN = 'Super Admin';

    public const NAMES = [
        self::SUPER_ADMIN,
    ];

    public static function contains(string $roleName): bool
    {
        return in_array($roleName, self::NAMES, true);
    }

    public static function actorIsSuperAdmin(): bool
    {
        return (bool) auth()->user()?->hasRole(self::SUPER_ADMIN);
    }

    /**
     * Roles the signed-in user may hand out. Only a Super Admin can make another Super Admin.
     */
    public static function assignableRoles()
    {
        return Role::query()
            ->when(!self::actorIsSuperAdmin(), fn ($query) => $query->where('name', '!=', self::SUPER_ADMIN))
            ->orderBy('name')
            ->get();
    }

    /**
     * Whether the signed-in user may edit or delete the given user.
     */
    public static function canManageUser($user): bool
    {
        return self::actorIsSuperAdmin() || !$user->hasRole(self::SUPER_ADMIN);
    }
}
