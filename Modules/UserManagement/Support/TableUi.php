<?php

namespace Modules\UserManagement\Support;

use Illuminate\Support\Facades\Blade;

/**
 * Small HTML pieces for DataTables columns, styled with the admin's component classes
 * (resources/css/app.css): action buttons, badges and avatars.
 */
class TableUi
{
    private static array $icons = [];

    /** The <x-icon> SVG for $name, rendered once per request. */
    public static function icon(string $name, string $class = 'size-4'): string
    {
        return self::$icons[$name . '|' . $class] ??= Blade::render('<x-icon :name="$name" :class="$class" />', compact('name', 'class'));
    }

    /**
     * An icon-only action button. $attributes are written as given (values escaped),
     * e.g. ['onclick' => 'deleteUser(1)', 'id' => 'deleteUser1'].
     * Give 'href' to get a link instead of a button.
     */
    public static function action(string $icon, string $title, string $variant = 'soft-primary', array $attributes = [], bool $disabled = false): string
    {
        $tag = isset($attributes['href']) ? 'a' : 'button';
        $class = trim('btn btn-' . $variant . ' btn-sm btn-icon ' . ($attributes['class'] ?? ''));
        unset($attributes['class']);

        $html = '<' . $tag . ($tag === 'button' ? ' type="button"' : '') . ' class="' . e($class) . '" title="' . e($title) . '" aria-label="' . e($title) . '"';
        foreach ($attributes as $name => $value) {
            $html .= ' ' . $name . '="' . e($value) . '"';
        }
        if ($disabled) {
            $html .= ' disabled';
        }

        return $html . '>' . self::icon($icon) . '</' . $tag . '>';
    }

    /** Wraps action buttons so they sit in one row. */
    public static function actions(string $buttons): string
    {
        return $buttons === '' ? '' : '<div class="flex items-center gap-1.5">' . $buttons . '</div>';
    }

    /** variant: success | warning | error | brand | gray */
    public static function badge(string $text, string $variant = 'gray', string $extra = ''): string
    {
        return '<span class="badge badge-' . $variant . ($extra ? ' ' . e($extra) : '') . '">' . e($text) . '</span>';
    }

    public static function avatar(?string $url, string $alt = ''): string
    {
        if (!$url) {
            return '';
        }

        return '<img src="' . e($url) . '" alt="' . e($alt) . '" class="mx-auto size-9 rounded-full object-cover ring-1 ring-gray-200 dark:ring-gray-700">';
    }
}
