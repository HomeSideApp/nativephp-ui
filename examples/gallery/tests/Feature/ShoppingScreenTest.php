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
            ->assertMissingElement('pressable', fn (array $n): bool => ($n['props']['ref'] ?? null) === 'manzanas');
    }

    public function test_shopping_list_cards_render_states_and_emit_intents(): void
    {
        Native::test(ShoppingScreen::class)
            ->assertSee('Compra semanal')
            ->assertSee('2 / 4 comprados')
            ->assertSee('Hogar')
            ->assertSee('Completada')
            ->assertSee('Lista vacía')
            ->assertSee('Lista nueva');

        Native::test(ShoppingScreen::class)
            ->tap('compra')
            ->assertSet('lastEvent', 'hs-shopping-list-card: open-requested=compra');

        // Long press is a distinct intent: it must not open the list.
        Native::test(ShoppingScreen::class)
            ->longPress('fiesta')
            ->assertSet('lastEvent', 'hs-shopping-list-card: menu-requested=fiesta');

        Native::test(ShoppingScreen::class)
            ->tap('menu-vacia')
            ->assertSet('lastEvent', 'hs-shopping-list-card: menu-requested=vacia');
    }

    public function test_category_headers_collapse_their_products(): void
    {
        $component = Native::test(ShoppingScreen::class);
        // Zanahorias appears in the category grid AND in the flat rows list.
        self::assertSame(2, substr_count((string) json_encode($component->tree()), 'Zanahorias'));

        $component->tap('verduras')->assertSet('lastEvent', 'hs-category-header: toggle-requested=verduras');

        $collapsed = (string) json_encode($component->tree());
        self::assertSame(1, substr_count($collapsed, 'Zanahorias'), 'collapsed category hides its grid tile');
        self::assertSame(2, substr_count($collapsed, 'Huevos'), 'other categories stay expanded');

        $component->tap('verduras');
        self::assertSame(2, substr_count((string) json_encode($component->tree()), 'Zanahorias'));
    }

    public function test_products_keep_stable_keys_when_reordered(): void
    {
        $listSection = function (string $tree): string {
            $start = strpos($tree, 'Compra semanal · lista');
            self::assertNotFalse($start);

            return substr($tree, $start);
        };

        $component = Native::test(ShoppingScreen::class);
        $beforeList = $listSection(json_encode($component->tree(), JSON_UNESCAPED_UNICODE));
        self::assertLessThan(strpos($beforeList, 'Manzanas'), strpos($beforeList, 'Huevos'));

        // manzanas is the disabled item: it renders no pressable anywhere.
        $component->assertMissingElement('pressable', fn (array $n): bool => ($n['props']['ref'] ?? null) === 'manzanas');

        $component->tap('Reordenar (último al inicio)');
        $afterList = $listSection(json_encode($component->tree(), JSON_UNESCAPED_UNICODE));

        // The flat list follows the new array order...
        self::assertLessThan(strpos($afterList, 'Huevos'), strpos($afterList, 'Manzanas'));
        // ...and every item keeps its own state/props (manzanas stays disabled,
        // huevos stays pressable): nothing went stale with the position.
        $component->assertMissingElement('pressable', fn (array $n): bool => ($n['props']['ref'] ?? null) === 'manzanas')
            ->assertElement('pressable', fn (array $n): bool => ($n['props']['ref'] ?? null) === 'huevos');

        // Deleting an item removes it everywhere; inserting keeps the rest intact.
        $component->call('removeItem', 'leche');
        $deleted = (string) json_encode($component->tree());
        self::assertStringNotContainsString('Leche', $deleted);
        self::assertStringContainsString('Huevos', $deleted);

        $component->call('insertItem', 'yogur', 'Yogur natural', '4 ud', 'lacteos');
        self::assertStringContainsString('Yogur natural', (string) json_encode($component->tree()));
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
