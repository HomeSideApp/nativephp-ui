<?php

declare(strict_types=1);

namespace HomeSide\NativeUi\Tests\Unit;

use HomeSide\NativeUi\Support\Icon\IconCatalog;
use HomeSide\NativeUi\Support\Icon\IconTint;
use PHPUnit\Framework\TestCase;

final class IconCatalogTest extends TestCase
{
    public function test_catalog_contains_all_reference_icons_with_geometry(): void
    {
        $names = IconCatalog::names();

        self::assertCount(105, $names);

        foreach (['package', 'boxes', 'qr-code', 'map-pin', 'arrow-right-left', 'undo-2', 'file-text', 'tag', 'archive', 'scan-line', 'layers', 'history', 'printer'] as $required) {
            self::assertTrue(IconCatalog::has($required), "{$required} is missing from the catalog");
        }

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

    public function test_tint_resolves_theme_roles_to_light_and_dark_hex_pairs(): void
    {
        self::assertSame(['light' => '#1E6B63', 'dark' => '#1E6B63'], IconTint::pair('#1e6b63'));
        self::assertSame(['light' => '#1E6B63', 'dark' => '#7CCBA2'], IconTint::pair('primary'));
        self::assertSame(['light' => '#4F5D66', 'dark' => '#B8C9C6'], IconTint::pair('on-surface-variant'));
        self::assertSame(['light' => '#1E6B63', 'dark' => '#F4F1E8'], IconTint::pair('on-secondary'));
        self::assertSame(['light' => '#B42318', 'dark' => '#F98F87'], IconTint::pair('destructive-text'));
        self::assertSame('#1E6B63', IconTint::resolve('primary'));

        $fallback = ['light' => '#153C3A', 'dark' => '#F4F1E8'];
        foreach (['', 'nope', '#12345', 'bg-red-500', null, 7] as $invalid) {
            self::assertSame($fallback, IconTint::pair($invalid), var_export($invalid, true).' must fall back to on-surface');
        }
    }
}
