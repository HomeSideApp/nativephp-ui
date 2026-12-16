<?php

declare(strict_types=1);

namespace HomeSide\NativeUi\Tests\Unit;

use HomeSide\NativeUi\Support\Color\Contrast;
use HomeSide\NativeUi\Support\Theme\Tokens;
use PHPUnit\Framework\TestCase;

final class ContrastTest extends TestCase
{
    public function test_every_semantic_pair_meets_wcag_aa_in_both_modes(): void
    {
        $tokens = Tokens::all();
        $pairs = $tokens['color']['contrastPairs'];

        foreach (['light', 'dark'] as $mode) {
            $colors = $tokens['color'][$mode];

            foreach ($pairs as [$foreground, $background]) {
                self::assertArrayHasKey($foreground, $colors, "missing {$mode}.{$foreground}");
                self::assertArrayHasKey($background, $colors, "missing {$mode}.{$background}");

                $ratio = Contrast::ratio($colors[$foreground], $colors[$background]);

                self::assertGreaterThanOrEqual(
                    Contrast::AA_TEXT,
                    $ratio,
                    sprintf('%s %s on %s is %.2f:1 (needs %.1f:1)', $mode, $foreground, $background, $ratio, Contrast::AA_TEXT)
                );
            }
        }
    }

    public function test_destructive_text_role_is_more_legible_than_the_dark_fill(): void
    {
        $dark = Tokens::all()['color']['dark'];

        self::assertGreaterThanOrEqual(
            Contrast::AA_TEXT,
            Contrast::ratio($dark['destructive-text'], $dark['surface'])
        );
        self::assertLessThan(
            Contrast::AA_TEXT,
            Contrast::ratio($dark['destructive'], $dark['surface']),
            'Once destructive itself reaches AA as text on dark surface, destructive-text can be retired.'
        );
    }

    public function test_muted_foreground_keeps_the_accessible_override(): void
    {
        $light = Tokens::all()['color']['light'];

        self::assertSame('#4F5D66', $light['on-surface-variant'], 'the package keeps the mobile theme role');
        self::assertGreaterThanOrEqual(Contrast::AA_TEXT, Contrast::ratio('#4F5D66', '#E6ECEF'));

        // Measured correction to the consumer theme comment: #5B6770 is 4.86:1
        // over #E6ECEF and 5.80:1 over surface, so it also reaches AA. The
        // package still ships #4F5D66 to stay identical to homeside-mobile.
        self::assertGreaterThanOrEqual(Contrast::AA_TEXT, Contrast::ratio('#5B6770', '#E6ECEF'));
    }

    public function test_hex_validation_and_ratio_symmetry(): void
    {
        self::assertTrue(Contrast::isValidHex('#1E6B63'));
        self::assertFalse(Contrast::isValidHex('1E6B63'));
        self::assertFalse(Contrast::isValidHex('#1E6B6'));
        self::assertFalse(Contrast::isValidHex('red'));
        self::assertFalse(Contrast::isValidHex(null));

        self::assertEqualsWithDelta(
            Contrast::ratio('#FFFFFF', '#000000'),
            21.0,
            0.01
        );
        self::assertEqualsWithDelta(
            Contrast::ratio('#153C3A', '#FFFFFF'),
            Contrast::ratio('#FFFFFF', '#153C3A'),
            0.0001
        );
    }
}
