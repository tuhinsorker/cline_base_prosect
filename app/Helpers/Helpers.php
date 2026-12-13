<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Modules\Localize\Entities\Language;
use Modules\Setting\Entities\Application;
use Modules\UserManagement\Entities\PerMenu;

if (!function_exists('age')) {
    function age($dob)
    {
        return Carbon::parse($dob)->age . ' Years';
    }
}

if (!function_exists('parentMenu')) {
    function parentMenu($menuId)
    {
        return PerMenu::where('id', $menuId)->first()?->menu_name;
    }
}

if (!function_exists('app_setting')) {
    function app_setting()
    {
        // A copy: the image paths below are turned into URLs, and an in-memory cache
        // (array, Octane) would otherwise hand back the already-changed object next time.
        $appSetting = clone Cache::rememberForever('appSetting', function () {
            return Application::with('currency')->first();
        });

        // Uploaded in Settings > Application; until then the defaults in public/assets/images
        $images = [
            'logo' => 'logo.svg',
            'sidebar_logo' => 'logo.svg',
            'sidebar_collapsed_logo' => 'logo-icon.svg',
            'favicon' => 'favicon.svg',
            'login_image' => null,
        ];
        foreach ($images as $field => $default) {
            $appSetting->$field = $appSetting->$field
                ? getImage($appSetting->$field)
                : ($default ? asset('public/assets/images/' . $default) : null);
        }
        // Set when a sidebar logo was uploaded; the layout then uses it in dark mode too
        $appSetting->has_custom_logo = (bool) $appSetting->getRawOriginal('sidebar_logo');

        return $appSetting;
    }
}

if (!function_exists('currency')) {
    function currency()
    {
        return Cache::remember('currency', 3600, function () {
            return app_setting()?->currency->symbol ?? null;
        });
    }
}

if (!function_exists('lang_setting')) {
    function lang_setting()
    {
        return Language::all();
    }
}

if (!function_exists('numberToWords')) {
    function numberToWords($number)
    {
        $f = new NumberFormatter('en', NumberFormatter::SPELLOUT);

        return ucwords($f->format($number) . ' ' . app_setting()->currency->title . ' Only');
    }
}

if (!function_exists('numberToMillionBillion')) {
    function numberToMillionBillion($number = '')
    {
        if ($number >= 1000000000) {
            return number_format($number / 1000000000, 2) . 'B';
        } elseif ($number >= 1000000) {
            return number_format($number / 1000000, 2) . 'M';
        } elseif ($number >= 1000) {
            return number_format($number / 1000, 2) . 'K';
        }

        return number_format($number);
    }
}

if (!function_exists('current_date')) {
    function current_date()
    {
        return Carbon::today()->toDateString();
    }
}

if (!function_exists('bt_number_format')) {
    /**
     * A number with the decimals set in Settings > Application (floating_number 1-4 = 0-3 decimals,
     * anything else 2). Negative amounts show as (1,234.00) when negative_amount_symbol is 2, else -1,234.00.
     */
    function bt_number_format($number)
    {
        $setting = app_setting();
        $decimals = [1 => 0, 2 => 1, 3 => 2, 4 => 3][$setting->floating_number] ?? 2;

        $value = (float) preg_replace('/[^\d.]/', '', (string) abs((float) $number));
        $formatted = number_format($value, $decimals, '.', ',');

        if ((float) $number >= 0) {
            return $formatted;
        }

        return $setting->negative_amount_symbol == 2
            ? '(' . $formatted . ')'
            : number_format(-$value, $decimals, '.', ',');
    }
}

if (!function_exists('size_convert')) {
    function size_convert(int $size): string
    {
        $unit = ['b', 'kb', 'mb', 'gb', 'tb', 'pb'];

        return @round($size / pow(1024, ($i = floor(log($size, 1024)))), 2) . ' ' . $unit[$i];
    }
}

if (!function_exists('logNow')) {
    function logNow(array $response = [], string $name = 'Default', string $log = 'error', mixed $user = null): void
    {
        activity()
            ->causedBy($user ?: auth()->user())
            ->withProperties([
                'url' => request()->fullUrl(),
                'method' => request()->method(),
                'input' => request()->all(),
                'response' => $response,
            ])
            ->useLog($name)
            ->log($log);
    }
}

if (!function_exists('assetUrl')) {
    function assetUrl()
    {
        return asset('public/assets/');
    }
}

if (!function_exists('current_flag')) {
    function current_flag(string $value): string
    {
        return Language::where('value', $value)->first()?->short_code ?: 'us';
    }
}

if (!function_exists('orderByData')) {
    function orderByData($req = null)
    {
        return ($req != null && $req[0]['dir'] == 'desc') ? 'ASC' : 'DESC';
    }
}

if (!function_exists('getImage')) {
    function getImage($url)
    {
        return $url ? asset('public/storage/' . $url) : asset('public/assets/images/no-image.svg');
    }
}

if (!function_exists('getBloodGroups')) {
    function getBloodGroups()
    {
        return array_combine(
            $groups = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'],
            $groups
        );
    }
}

// Day abbreviation => number (1 = Saturday ... 7 = Friday)
if (!function_exists('dayToInt')) {
    function dayToInt(): array
    {
        return ['sat' => 1, 'sun' => 2, 'mon' => 3, 'tue' => 4, 'wed' => 5, 'thu' => 6, 'fri' => 7];
    }
}

if (!function_exists('dayArray')) {
    function dayArray(): array
    {
        return [
            '1' => 'Saturday',
            '2' => 'Sunday',
            '3' => 'Monday',
            '4' => 'Tuesday',
            '5' => 'Wednesday',
            '6' => 'Thursday',
            '7' => 'Friday',
        ];
    }
}

if (!function_exists('user_type')) {
    /** Title of a user type id (see the user_types table). */
    function user_type($type)
    {
        return [1 => 'Super Admin', 2 => 'Admin User'][(int) $type] ?? null;
    }
}

if (!function_exists('randstrGen')) {
    function randstrGen($mode = 1, $len = 10)
    {
        $modes = [
            1 => 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789',
            2 => '0123456789',
            3 => 'abcdefghijklmnopqrstuvwxyz0123456789',
            4 => '0123456789',
        ];
        $chars = $modes[$mode] ?? $modes[1];

        $out = '';
        for ($i = 0; $i < $len; $i++) {
            $out .= $chars[random_int(0, strlen($chars) - 1)];
        }

        return $out;
    }
}

if (!function_exists('safeHtml')) {
    /** Rich text from users: basic formatting stays; scripts, event handlers and javascript: links are removed. */
    function safeHtml(?string $html): string
    {
        static $purifier;
        if (trim((string) $html) === '') {
            return '';
        }
        if (!$purifier) {
            $config = \HTMLPurifier_Config::createDefault();
            $config->set('Cache.SerializerPath', storage_path('framework/cache'));
            $config->set('HTML.Allowed', 'p,br,b,strong,i,em,u,ul,ol,li,span,div,h3,h4,h5,h6,table,thead,tbody,tr,td,th,a[href]');
            $config->set('URI.AllowedSchemes', ['http' => true, 'https' => true, 'mailto' => true]);
            $config->set('HTML.TargetBlank', true);
            $purifier = new \HTMLPurifier($config);
        }

        return $purifier->purify(html_entity_decode((string) $html));
    }
}

if (!function_exists('lineText')) {
    /** Plain text that keeps its line breaks (<br> becomes a new line); everything else is escaped. */
    function lineText(?string $text): string
    {
        $text = preg_replace('/<br\s*\/?>/i', "\n", html_entity_decode((string) $text));

        return nl2br(e(trim(strip_tags($text))));
    }
}

if (!function_exists('uploadExtension')) {
    /**
     * Extension to save an upload under, worked out from the file's content (never the client's name).
     * Anything outside the allowed list is refused, so a .php, .html or .svg upload can never be stored.
     */
    function uploadExtension(\Illuminate\Http\UploadedFile $file, array $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp']): string
    {
        $extension = strtolower((string) $file->guessExtension());
        abort_unless($extension !== '' && in_array($extension, $allowed, true), 422, __('Invalid file type.'));

        return $extension;
    }
}

if (!function_exists('userAvatar')) {
    /** A user's photo, or the generic avatar when none was uploaded or the file is gone. */
    function userAvatar($user): string
    {
        $path = $user?->profile_image;

        return $path && Storage::disk('public')->exists($path)
            ? getImage($path)
            : asset('public/assets/images/avatar.svg');
    }
}
