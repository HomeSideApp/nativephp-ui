<?php

declare(strict_types=1);

namespace HomeSide\NativeUi\Tests\Unit;

use HomeSide\NativeUi\Support\Color\CategoryColor;
use HomeSide\NativeUi\Support\Color\Contrast;
use HomeSide\NativeUi\Support\Theme\Tokens;
use PHPUnit\Framework\TestCase;

final class CategoryColorTest extends TestCase
{
    /** @return array<string, string> */
    private function theme(string $mode): array
    {
        return Tokens::all()['color'][$mode];
    }

    public function test_invalid_and_missing_colours_fall_back_to_semantic_tokens(): void
    {
        foreach (['light', 'dark'] as $mode) {
            $theme = $this->theme($mode);

            foreach ([null, '', 'blue', '#12345', '#GGGGGG', 'rgb(0,0,0)', '#1234567'] as $invalid) {
                $resolved = CategoryColor::resolve($invalid, $theme);

                self::assertTrue($resolved['fallback'], var_export($invalid, true).' must fall back');
                self::assertNull($resolved['source']);
                self::assertSame($theme['surface-variant'], $resolved['tint']);
                self::assertSame($theme['outline-variant'], $resolved['border']);
                self::assertSame($theme['on-surface-variant'], $resolved['text']);
            }
        }
    }

    public function test_valid_colour_in_light_and_dark_keeps_text_legible(): void
    {
        $samples = ['#1E6B63', '#B42318', '#7B7460', '#184E88', '#D9E8B6', '#FFFFFF', '#000000', '#2FA090'];

        foreach (['light', 'dark'] as $mode) {
            $theme = $this->theme($mode);

            foreach ($samples as $sample) {
                $resolved = CategoryColor::resolve($sample, $theme);

                self::assertFalse($resolved['fallback']);
                self::assertSame(strtoupper($sample), $resolved['source']);
                self::assertTrue(Contrast::isValidHex($resolved['tint']));
                self::assertTrue(Contrast::isValidHex($resolved['border']));
                self::assertNotSame($resolved['tint'], $resolved['border']);

                self::assertGreaterThanOrEqual(
                    Contrast::AA_TEXT,
                    Contrast::ratio($resolved['text'], $resolved['tint']),
                    "{$mode} {$sample}: text on tint must reach AA"
                );
            }
        }
    }

    public function test_the_same_colour_resolves_differently_per_mode(): void
    {
        $light = CategoryColor::resolve('#1E6B63', $this->theme('light'));
        $dark = CategoryColor::resolve('#1E6B63', $this->theme('dark'));

        self::assertNotSame($light['tint'], $dark['tint']);
    }
}
