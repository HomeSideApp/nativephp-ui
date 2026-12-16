<?php

namespace Tests\Feature;

use App\NativeComponents\ShoppingScreen;
use Native\Mobile\Testing\Native;
use Tests\TestCase;

final class ShoppingScreenTest extends TestCase
{
    public function test_recipe_cards_render_with_image_placeholder_badge_and_meta(): void
    {
        Native::test(ShoppingScreen::class)
            ->assertSee('Pasta al pesto de albahaca')
            ->assertSee('Fácil')
            ->assertSee('25 min')
            ->assertSee('7 productos')
            ->assertSee('3 utensilios')
            ->assertSee('Tortilla de patatas')
            ->assertElement('image', fn (array $n): bool => str_ends_with((string) ($n['props']['src'] ?? ''), 'recipe-placeholder.png'))
            ->assertElement('hs_icon', fn (array $n): bool => ($n['props']['name'] ?? null) === 'image')
            ->assertMissingElement('webview');
    }

    public function test_recipe_card_emits_open_requested_with_the_id(): void
    {
        Native::test(ShoppingScreen::class)
            ->tap('pesto')
            ->assertSet('lastEvent', 'hs-recipe-card: open-requested=pesto');
    }

    public function test_active_card_carries_badge_body_and_footer(): void
    {
        Native::test(ShoppingScreen::class)
            ->assertSee('Casa (Hogar activo)')
            ->assertSee('Activo')
            ->assertSee('18 ítems · 24 recetas')
            ->assertSee('428,50 €')
            ->assertSee('Ejemplo de tarjeta sin fotografía');
    }

    public function test_food_tiles_show_their_data_and_emit_with_the_domain_id(): void
    {
        Native::test(ShoppingScreen::class)
            ->assertSee('Huevos')
            ->assertSee('6 ud')
            ->assertSee('Zanahorias')
            ->assertSee('Pan')
            ->assertSee('Leche');

        Native::test(ShoppingScreen::class)
            ->tap('huevos')
            ->assertSet('lastEvent', 'hs-product-tile: toggle-requested=huevos');
    }

    public function test_food_tiles_emit_edit_requested_with_the_domain_id(): void
    {
        Native::test(ShoppingScreen::class)
            ->call('editItem', 'pan')
            ->assertSet('lastEvent', 'hs-product-tile: edit-requested=pan');
    }

    public function test_food_tiles_carry_light_and_dark_category_tints(): void
    {
        $component = Native::test(ShoppingScreen::class);
        $tree = json_encode($component->tree());

        self::assertStringContainsString('#', $tree);
        self::assertStringContainsString('dark', $tree, 'dark companion must be emitted for category tints');
    }

    public function test_disabled_tile_has_no_pressable(): void
    {
        Native::test(ShoppingScreen::class)
            ->assertMissingElement('pressable', fn (array $n): bool => ($n['props']['ref'] ?? null) === 'disabled');
    }

    public function test_dropdown_opens_selects_and_emits_action(): void
    {
        Native::test(ShoppingScreen::class)
            ->assertDontSee('Crear nuevo hogar')
            ->tap('Casa')
            ->assertSet('householdOpen', true)
            ->assertSee('Crear nuevo hogar')
            ->assertSee('Piso playa')
            ->tap('option-playa')
            ->assertSet('household', 'playa')
            ->assertSet('householdOpen', false)
            ->assertSet('lastEvent', 'hs-dropdown: select-requested=playa');

        Native::test(ShoppingScreen::class)
            ->tap('Casa')
            ->tap('Crear nuevo hogar')
            ->assertSet('householdOpen', false)
            ->assertSet('lastEvent', 'hs-dropdown: action-requested');
    }
}
