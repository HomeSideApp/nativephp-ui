<?php

declare(strict_types=1);

namespace HomeSide\NativeUi\Support\Theme;

/**
 * Projects design/tokens.json into the shape nativephp/mobile-ui reads from
 * config/native-ui.php (`theme` colour maps, radius and font-scale tokens,
 * plus the `fonts` alias map).
 */
final class NativeUiTheme
{
    /**
     * @param  array<string, mixed>|null  $tokens
     * @return array<string, mixed>
     */
    public static function config(?array $tokens = null): array
    {
        $tokens ??= Tokens::all();
        $radius = $tokens['radius'] ?? [];
        $radiusTokens = $tokens['nativeUi']['radiusTokens'] ?? [];

        $theme = [
            'light' => $tokens['color']['light'] ?? [],
            'dark' => $tokens['color']['dark'] ?? [],
        ];

        foreach ($radiusTokens as $classToken => $scaleKey) {
            if (isset($radius[$scaleKey])) {
                $theme[$classToken] = $radius[$scaleKey];
            }
        }

        foreach ($tokens['nativeUi']['fontScaleTokens'] ?? [] as $classToken => $value) {
            $theme[$classToken] = $value;
        }

        return [
            'theme' => $theme,
            'fonts' => self::fonts($tokens),
        ];
    }

    /**
     * @param  array<string, mixed>  $tokens
     * @return array<string, string>
     */
    public static function fonts(array $tokens): array
    {
        $fonts = ['default' => $tokens['fonts']['default'] ?? 'Inter-Regular'];

        foreach ($tokens['fonts']['families'] ?? [] as $family) {
            $token = $family['token'];
            foreach ($family['files'] as $weight => $file) {
                $weight = (string) $weight;
                $name = preg_replace('/\.ttf$/i', '', $file);
                $alias = $weight === '400' ? $token : $token.'-'.self::weightName($weight);
                $fonts[$alias] = $name;
            }
        }

        return $fonts;
    }

    private static function weightName(string $weight): string
    {
        return match ($weight) {
            '500' => 'medium',
            '600' => 'semibold',
            '700' => 'bold',
            '800' => 'extrabold',
            default => $weight,
        };
    }
}
