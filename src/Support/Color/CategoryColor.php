<?php

declare(strict_types=1);

namespace HomeSide\NativeUi\Support\Color;

/**
 * Turns an application-supplied category colour (data, not brand) into a
 * legible triad: tinted surface, border and text colour.
 *
 * Invalid, missing or unsafe values fall back to the semantic surface tokens.
 */
final class CategoryColor
{
    /**
     * @param  array<string, string>  $theme  one mode's colour map
     * @return array{tint: string, border: string, text: string, source: ?string, fallback: bool}
     */
    public static function resolve(?string $hex, array $theme): array
    {
        $surface = $theme['surface'] ?? '#FFFFFF';
        $onSurface = $theme['on-surface'] ?? '#153C3A';

        if (! Contrast::isValidHex($hex)) {
            return self::fallback($theme);
        }

        /** @var string $hex */
        $hex = strtoupper($hex);

        $tint = Contrast::mix($hex, $surface, 0.14);
        $border = Contrast::mix($hex, $surface, 0.45);

        if ($border === $tint) {
            // The category colour equals the surface (e.g. #FFFFFF in light mode):
            // keep the border visible with the theme outline token.
            $border = $theme['outline'] ?? $onSurface;
        }

        $text = $onSurface;

        foreach ([$hex, Contrast::mix($hex, $onSurface, 0.35), $onSurface] as $candidate) {
            if (Contrast::passes($candidate, $tint, Contrast::AA_TEXT)) {
                $text = $candidate;
                break;
            }
        }

        return [
            'tint' => $tint,
            'border' => $border,
            'text' => $text,
            'source' => $hex,
            'fallback' => false,
        ];
    }

    /**
     * @param  array<string, string>  $theme
     * @return array{tint: string, border: string, text: string, source: null, fallback: true}
     */
    public static function fallback(array $theme): array
    {
        return [
            'tint' => $theme['surface-variant'] ?? '#E6ECEF',
            'border' => $theme['outline-variant'] ?? '#E6ECEF',
            'text' => $theme['on-surface-variant'] ?? '#4F5D66',
            'source' => null,
            'fallback' => true,
        ];
    }
}
