<?php

declare(strict_types=1);

namespace HomeSide\NativeUi\Support\Color;

/**
 * WCAG 2.1 contrast helpers over #rrggbb colours.
 */
final class Contrast
{
    public const AA_TEXT = 4.5;

    public const AA_LARGE_TEXT = 3.0;

    public static function isValidHex(mixed $value): bool
    {
        return is_string($value) && preg_match('/^#[0-9a-fA-F]{6}$/', $value) === 1;
    }

    public static function luminance(string $hex): float
    {
        $channels = [];

        foreach ([1, 3, 5] as $offset) {
            $value = hexdec(substr($hex, $offset, 2)) / 255;
            $channels[] = $value <= 0.03928
                ? $value / 12.92
                : (($value + 0.055) / 1.055) ** 2.4;
        }

        return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
    }

    public static function ratio(string $foreground, string $background): float
    {
        $a = self::luminance($foreground);
        $b = self::luminance($background);

        return (max($a, $b) + 0.05) / (min($a, $b) + 0.05);
    }

    public static function passes(string $foreground, string $background, float $minimum = self::AA_TEXT): bool
    {
        return self::ratio($foreground, $background) >= $minimum;
    }

    /** Mix $color over $base; $amount is the share of $color (0..1). */
    public static function mix(string $color, string $base, float $amount): string
    {
        $amount = max(0.0, min(1.0, $amount));
        $out = '#';

        foreach ([1, 3, 5] as $offset) {
            $c = hexdec(substr($color, $offset, 2));
            $b = hexdec(substr($base, $offset, 2));
            $mixed = (int) round($c * $amount + $b * (1 - $amount));
            $out .= str_pad(dechex(max(0, min(255, $mixed))), 2, '0', STR_PAD_LEFT);
        }

        return strtoupper($out);
    }
}
