<?php

declare(strict_types=1);

namespace App\Support;

use HomeSide\NativeUi\Support\Theme\NativeUiTheme;
use Native\Mobile\Edge\TailwindParser;
use Native\Mobile\UI\Theme;

/**
 * Gallery-only light/dark/system override.
 *
 * mobile-ui 0.11.0 has no mode setter: every renderer resolves the active
 * token set from the system colour scheme (isSystemInDarkTheme) and PHP
 * resolves `*-theme-*` classes into a light hex plus a dark companion that the
 * native layer picks at draw time. There is therefore no supported way to
 * force a mode... except by changing what the two slots contain: pushing the
 * light palette into BOTH slots (or the dark palette into both) makes both
 * branches resolve to the requested mode.
 *
 * This never touches vendor code and is used only by the gallery demo.
 */
final class ThemeMode
{
    public const SYSTEM = 'system';

    public const LIGHT = 'light';

    public const DARK = 'dark';

    public static function next(string $mode): string
    {
        return match ($mode) {
            self::SYSTEM => self::LIGHT,
            self::LIGHT => self::DARK,
            default => self::SYSTEM,
        };
    }

    public static function label(string $mode): string
    {
        return match ($mode) {
            self::LIGHT => 'Light',
            self::DARK => 'Dark',
            default => 'System',
        };
    }

    /**
     * Pristine palettes from design/tokens.json (theme light/dark are
     * identical to the gallery config/native-ui.php, which Theme::merge
     * mutates in place).
     *
     * @return array{light: array<string, string>, dark: array<string, string>}
     */
    public static function original(): array
    {
        $theme = NativeUiTheme::config()['theme'];

        return ['light' => $theme['light'], 'dark' => $theme['dark']];
    }

    public static function apply(string $mode): void
    {
        $original = self::original();

        $payload = match ($mode) {
            self::LIGHT => ['light' => $original['light'], 'dark' => $original['light']],
            self::DARK => ['light' => $original['dark'], 'dark' => $original['dark']],
            default => ['light' => $original['light'], 'dark' => $original['dark']],
        };

        Theme::merge($payload);

        // TailwindParser caches parsed class strings (keyed only by the class
        // string), so a cached `bg-theme-*` would keep the previous hex after
        // the palette swap. mobile-ui clears the cache only when registering
        // the resolvers, never when tokens change.
        TailwindParser::clearCache();
    }
}
