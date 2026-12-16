<?php

namespace Tests\Feature;

use App\NativeComponents\IconsScreen;
use HomeSide\NativeUi\Support\Icon\IconCatalog;
use Native\Mobile\Testing\Native;
use Tests\TestCase;

final class IconsScreenTest extends TestCase
{
    public function test_it_lists_the_whole_catalog_and_the_fallback_section(): void
    {
        Native::test(IconsScreen::class)
            ->assertSee('Icons')
            ->assertSee('Invalid name (fallback)')
            ->assertSee('not-a-real-icon')
            ->assertSee('home')
            ->assertSee('zoom-in')
            ->assertSee('Catalog (91)');
    }

    public function test_wire_props_are_validated_before_reaching_the_renderer(): void
    {
        Native::test(IconsScreen::class)
            ->assertElement('hs_icon', fn (array $node): bool => ($node['props']['name'] ?? null) === 'home')
            ->assertElement('hs_icon', fn (array $node): bool => ($node['props']['name'] ?? null) === 'alert-circle')
            ->assertElement('hs_icon', fn (array $node): bool => ($node['props']['size'] ?? null) === 16)
            ->assertElement('hs_icon', fn (array $node): bool => ($node['props']['size'] ?? null) === 32)
            ->assertElement('hs_icon', fn (array $node): bool => ($node['props']['tint'] ?? null) === '#153C3A' && ($node['props']['dark_tint'] ?? null) === '#F4F1E8')
            ->assertElement('hs_icon', fn (array $node): bool => ($node['props']['tint'] ?? null) === '#B42318')
            ->assertElement('hs_icon', fn (array $node): bool => ($node['props']['decorative'] ?? true) === false)
            ->assertMissingElement('webview');
    }

    public function test_the_catalog_stays_closed(): void
    {
        self::assertCount(91, IconCatalog::names());
    }
}
