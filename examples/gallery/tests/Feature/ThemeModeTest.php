<?php

namespace Tests\Feature;

use App\NativeComponents\Gallery;
use App\Support\ThemeMode;
use HomeSide\NativeUi\Components\Shopping\ProductTile;
use Native\Mobile\Edge\TailwindParser;
use Native\Mobile\Testing\Native;
use Tests\TestCase;

final class ThemeModeTest extends TestCase
{
    protected function tearDown(): void
    {
        ThemeMode::apply(ThemeMode::SYSTEM);
        parent::tearDown();
    }

    public function test_cycle_order_is_system_light_dark(): void
    {
        self::assertSame('light', ThemeMode::next('system'));
        self::assertSame('dark', ThemeMode::next('light'));
        self::assertSame('system', ThemeMode::next('dark'));
        self::assertSame('system', ThemeMode::next('bogus'));
    }

    public function test_forcing_dark_pushes_the_dark_palette_into_both_slots(): void
    {
        ThemeMode::apply(ThemeMode::DARK);

        self::assertSame('#0B2F2F', config('native-ui.theme.light.background'));
        self::assertSame('#0B2F2F', config('native-ui.theme.dark.background'));
        self::assertSame('#F4F1E8', config('native-ui.theme.light.on-surface'));
    }

    public function test_forcing_light_pushes_the_light_palette_into_both_slots(): void
    {
        ThemeMode::apply(ThemeMode::LIGHT);

        self::assertSame('#FBFCFA', config('native-ui.theme.light.background'));
        self::assertSame('#FBFCFA', config('native-ui.theme.dark.background'));
        self::assertSame('#153C3A', config('native-ui.theme.dark.on-surface'));
    }

    public function test_system_mode_restores_the_original_pair(): void
    {
        ThemeMode::apply(ThemeMode::DARK);
        ThemeMode::apply(ThemeMode::SYSTEM);

        self::assertSame('#FBFCFA', config('native-ui.theme.light.background'));
        self::assertSame('#0B2F2F', config('native-ui.theme.dark.background'));
    }

    public function test_swapping_the_palette_re_resolves_cached_theme_classes(): void
    {
        $before = TailwindParser::parse('bg-theme-background');
        self::assertSame('#FBFCFA', $before['bg'] ?? null);

        ThemeMode::apply(ThemeMode::DARK);

        $after = TailwindParser::parse('bg-theme-background');
        self::assertSame('#0B2F2F', $after['bg'] ?? null);
    }

    public function test_product_tint_follows_the_forced_mode(): void
    {
        ThemeMode::apply(ThemeMode::LIGHT);

        $tile = new ProductTile;
        $tile->categoryColor = '#42A5F5';
        $classes = $tile->tintClasses();

        preg_match_all('/#[0-9A-F]{6}/', $classes, $matches);
        $unique = array_unique($matches[0]);

        // Forced light: both slots use the light surface, so the dark
        // companion equals the light tint (no dark-on-light mismatch).
        self::assertCount(2, $unique, $classes);
        self::assertStringContainsString('dark:bg-[#E5F2FE]', $classes);
    }

    public function test_product_tint_keeps_light_and_dark_pair_in_system_mode(): void
    {
        ThemeMode::apply(ThemeMode::SYSTEM);

        $tile = new ProductTile;
        $tile->categoryColor = '#42A5F5';
        $classes = $tile->tintClasses();

        preg_match_all('/#[0-9A-F]{6}/', $classes, $matches);

        self::assertCount(4, array_unique($matches[0]), 'system mode keeps distinct light + dark tints');
        self::assertStringContainsString('bg-[#E5F2FE]', $classes);
        self::assertStringNotContainsString('dark:bg-[#E5F2FE]', $classes);
    }

    public function test_gallery_button_cycles_the_mode(): void
    {
        Native::test(Gallery::class)
            ->assertSee('Theme: System')
            ->tap('Theme: System')
            ->assertSet('themeMode', 'light')
            ->assertSee('Theme: Light')
            ->tap('Theme: Light')
            ->assertSet('themeMode', 'dark')
            ->assertSee('Theme: Dark')
            ->tap('Theme: Dark')
            ->assertSet('themeMode', 'system');
    }
}
