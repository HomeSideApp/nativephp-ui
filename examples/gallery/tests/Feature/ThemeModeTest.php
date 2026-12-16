<?php

namespace Tests\Feature;

use App\NativeComponents\Gallery;
use App\Support\ThemeMode;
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
