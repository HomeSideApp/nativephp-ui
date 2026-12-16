<?php

declare(strict_types=1);

namespace HomeSide\NativeUi\Support\Icon;

use HomeSide\NativeUi\Support\Color\Contrast;
use HomeSide\NativeUi\Support\Theme\Tokens;

/**
 * Tint validation for hs-icon.
 *
 * Accepted: a literal #RRGGBB colour, or a theme role name (resolved by the
 * native renderer against the active light/dark token set). Anything else
 * falls back to `on-surface`.
 */
final class IconTint
{
    public const DEFAULT_ROLE = 'on-surface';

    public static function resolve(mixed $tint): string
    {
        if (! is_string($tint)) {
            return self::DEFAULT_ROLE;
        }

        $value = trim($tint);

        if ($value === '') {
            return self::DEFAULT_ROLE;
        }

        if (Contrast::isValidHex($value)) {
            return strtoupper($value);
        }

        if (in_array($value, self::roles(), true)) {
            return $value;
        }

        return self::DEFAULT_ROLE;
    }

    /** @return list<string> */
    public static function roles(): array
    {
        $roles = array_keys(Tokens::all()['color']['light'] ?? []);
        sort($roles);

        return $roles;
    }
}
