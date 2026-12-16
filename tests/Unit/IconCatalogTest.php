<?php

declare(strict_types=1);

namespace HomeSide\NativeUi\Tests\Unit;

use HomeSide\NativeUi\Support\Icon\IconCatalog;
use HomeSide\NativeUi\Support\Icon\IconTint;
use PHPUnit\Framework\TestCase;

final class IconCatalogTest extends TestCase
{
    public function test_catalog_contains_all_84_reference_icons_with_geometry(): void
    {
        $names = IconCatalog::names();

        self::assertCount(84, $names);

        foreach ($names as $name) {
            $paths = IconCatalog::paths($name);
            self::assertNotEmpty($paths, "{$name} has no geometry");
            foreach ($paths as $path) {
                self::assertNotSame('', trim($path), "{$name} has an empty path");
            }
        }
    }

    public function test_unknown_empty_and_non_string_names_fall_back(): void
    {
        $fallback = IconCatalog::fallback();

        self::assertSame('alert-circle', $fallback);

        foreach (['', 'not-a-real-icon', 'HOME', 'home ', null, 42, ['home']] as $invalid) {
            self::assertSame($fallback, IconCatalog::resolve($invalid));
            self::assertFalse(IconCatalog::has($invalid));
        }

        self::assertSame($fallback, IconCatalog::resolve('home') === 'home' ? $fallback : 'unreachable');
        self::assertSame('home', IconCatalog::resolve('home'));
        self::assertSame(IconCatalog::paths('alert-circle'), IconCatalog::paths('not-a-real-icon'));
    }

    public function test_size_is_clamped_to_the_supported_range(): void
    {
        self::assertSame(12, IconCatalog::clampSize(11));
        self::assertSame(12, IconCatalog::clampSize(12));
        self::assertSame(24, IconCatalog::clampSize(24));
        self::assertSame(32, IconCatalog::clampSize(32));
        self::assertSame(64, IconCatalog::clampSize(64));
        self::assertSame(64, IconCatalog::clampSize(65));
        self::assertSame(20, IconCatalog::clampSize('20.4'));
        self::assertSame(24, IconCatalog::clampSize('abc'));
        self::assertSame(24, IconCatalog::clampSize(null));
    }

    public function test_tint_accepts_hex_or_theme_role_and_falls_back_otherwise(): void
    {
        self::assertSame('#1E6B63', IconTint::resolve('#1e6b63'));
        self::assertSame('#7CCBA2', IconTint::resolve('  #7CCBA2 '));
        self::assertSame('primary', IconTint::resolve('primary'));
        self::assertSame('on-surface-variant', IconTint::resolve('on-surface-variant'));
        self::assertSame('destructive-text', IconTint::resolve('destructive-text'));

        foreach (['', 'nope', '#12345', 'bg-red-500', null, 7] as $invalid) {
            self::assertSame(IconTint::DEFAULT_ROLE, IconTint::resolve($invalid));
        }
    }
}
