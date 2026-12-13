<?php

namespace App\Support;

use Illuminate\Contracts\Auth\Authenticatable;

/**
 * Builds the backend sidebar for one user from config/sidebar.php: keeps the
 * items their account type and permissions allow, resolves each link and
 * marks the current page. Hiding a link here is not access control; the
 * routes and controllers check permissions on their own.
 */
class Sidebar
{
    public static function for(?Authenticatable $user): array
    {
        if (!$user) {
            return [];
        }

        $type = (int) $user->user_type_id;

        return self::dropEmptyHeadings(self::build(config('sidebar', []), $user, $type));
    }

    /** A heading with no visible item under it (before the next heading) is left out. */
    private static function dropEmptyHeadings(array $menu): array
    {
        $out = [];
        foreach ($menu as $i => $entry) {
            if (isset($entry['heading'])) {
                $next = $menu[$i + 1] ?? null;
                if (!$next || isset($next['heading'])) {
                    continue;
                }
            }
            $out[] = $entry;
        }

        return $out;
    }

    private static function build(array $items, Authenticatable $user, int $type): array
    {
        $menu = [];

        foreach ($items as $item) {
            if (!self::allowed($item, $user, $type)) {
                continue;
            }

            if (isset($item['heading'])) {
                $menu[] = ['heading' => __($item['heading'])];
                continue;
            }

            $entry = [
                'key'   => $item['key'] ?? \Illuminate\Support\Str::slug($item['label']),
                'label' => __($item['label']),
                'icon'  => $item['icon'] ?? 'dashboard', // a name from <x-icon>
            ];

            if (isset($item['children'])) {
                $entry['children'] = self::build($item['children'], $user, $type);
                if (!$entry['children']) {
                    continue; // nothing inside the user may open
                }
                $entry['active'] = self::matches($item) || collect($entry['children'])->contains('active', true);
            } else {
                $url = self::url($item, $type);
                if ($url === null) {
                    continue;
                }
                $entry['url']    = $url;
                $entry['active'] = self::matches($item) || url()->current() === $url;
            }

            $menu[] = $entry;
        }

        return $menu;
    }

    private static function allowed(array $item, Authenticatable $user, int $type): bool
    {
        if (isset($item['types']) && !in_array($type, $item['types'], true)) {
            return false;
        }

        foreach ((array) ($item['can'] ?? []) as $permission) {
            if (!$user->can($permission)) {
                return false;
            }
        }

        if (isset($item['canany']) && !$user->canAny($item['canany'])) {
            return false;
        }

        return true;
    }

    private static function url(array $item, int $type): ?string
    {
        $route = $item['route'] ?? null;
        if (is_array($route)) {
            $route = $route[$type] ?? null;
        }

        if (!$route) {
            return null;
        }

        return route($route) . ($item['suffix'] ?? '');
    }

    private static function matches(array $item): bool
    {
        if (!empty($item['active']) && request()->is(...$item['active'])) {
            return true;
        }

        return !empty($item['active_routes']) && request()->routeIs(...$item['active_routes']);
    }
}
