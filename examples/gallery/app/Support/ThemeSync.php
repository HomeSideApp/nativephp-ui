<?php

declare(strict_types=1);

namespace App\Support;

use Native\Mobile\UI\Theme;

/**
 * Re-pushes the effective PHP theme to the mobile-ui native token store in a
 * live request so native elements (inputs, toggle, checkbox, progress,
 * popover, date picker) never keep a stale palette after a forced mode.
 */
final class ThemeSync
{
    public static function ensure(): void
    {
        if (class_exists(Theme::class)) {
            Theme::merge([]);
        }
    }
}
