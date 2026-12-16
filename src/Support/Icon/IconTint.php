<?php

declare(strict_types=1);

namespace HomeSide\NativeUi\Support\Icon;

use HomeSide\NativeUi\Support\Color\Contrast;
use HomeSide\NativeUi\Support\Theme\Tokens;

/**
 * Tint resolution for hs-icon.
 *
 * Accepted: a literal #RRGGBB colour or a theme role name. Role names are
 * resolved HERE to an explicit light + dark hex pair (from the consumer theme
 * in config, which Theme::merge keeps in sync, falling back to
 * design/tokens.json), so the native renderer never depends on the mobile-ui
 * native token store — our plugin renderer resolved that to mobile-ui's
 * fallback palette (primary #0F766E, on-secondary white), which painted
 * icons in the wrong colour.
 */
final class IconTint
{
    public const DEFAULT_ROLE = 'on-surface';

    /**
     * @return array{light: string, dark: string}
     */
    public static function pair(mixed $tint): array
    {
        $fallback = self::rolePair(self::DEFAULT_ROLE) ?? ['light' => '#000000', 'dark' => '#FFFFFF'];

        if (! is_string($tint)) {
            return $fallback;
        }

        $value = trim($tint);

        if ($value === '') {
            return $fallback;
        }

        if (Contrast::isValidHex($value)) {
            $hex = strtoupper($value);

            return ['light' => $hex, 'dark' => $hex];
        }

        if (in_array($value, self::roles(), true)) {
            return self::rolePair($value) ?? $fallback;
        }

        return $fallback;
    }

    public static function resolve(mixed $tint): string
    {
        return self::pair($tint)['light'];
    }

    /**
     * @return array{light: string, dark: string}|null
     */
    private static function rolePair(string $role): ?array
    {
        $light = self::themeValue('light', $role);
        $dark = self::themeValue('dark', $role);

        if (! Contrast::isValidHex($light)) {
            return null;
        }

        return [
            'light' => strtoupper((string) $light),
            'dark' => Contrast::isValidHex($dark) ? strtoupper((string) $dark) : strtoupper((string) $light),
        ];
    }

    private static function themeValue(string $mode, string $role): mixed
    {
        if (function_exists('app') && app()->bound('config')) {
            $value = config('native-ui.theme.'.$mode.'.'.$role);

            if (is_string($value) && $value !== '') {
                return $value;
            }
        }

        return Tokens::all()['color'][$mode][$role] ?? null;
    }

    /** @return list<string> */
    public static function roles(): array
    {
        $roles = array_keys(Tokens::all()['color']['light'] ?? []);
        sort($roles);

        return $roles;
    }
}
