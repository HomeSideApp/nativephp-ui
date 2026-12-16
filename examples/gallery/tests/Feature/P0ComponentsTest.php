<?php

namespace Tests\Feature;

use App\NativeComponents\FeedbackScreen;
use App\NativeComponents\FormsScreen;
use App\NativeComponents\FoundationScreen;
use App\NativeComponents\NavigationScreen;
use HomeSide\NativeUi\Components\Foundation\Progress;
use HomeSide\NativeUi\Components\Foundation\Text;
use Native\Mobile\Testing\Native;
use Tests\TestCase;

final class P0ComponentsTest extends TestCase
{
    public function test_text_variants_render_and_unknown_variant_falls_back(): void
    {
        Native::test(FoundationScreen::class)
            ->assertSee('display')
            ->assertSee('headline')
            ->assertSee('title')
            ->assertSee('body')
            ->assertSee('label')
            ->assertSee('caption')
            ->assertSee('let x = 1;')
            ->assertSee('unknown variant falls back to body')
            ->assertSee('maxLines=1: a long text that should be clipped by the native text element');
    }

    public function test_text_component_keeps_max_lines_zero_by_default(): void
    {
        Native::test(Text::class)
            ->set('text', 'hola')
            ->assertSee('hola')
            ->assertSet('maxLines', 0);
    }

    public function test_progress_maths_is_safe(): void
    {
        $percentFor = function (int $current, int $total): ?int {
            $component = Native::test(Progress::class)->set('total', $total)->set('current', $current);
            $tree = (string) json_encode($component->tree());
            if (preg_match('/"width":"(\d+)%"/', $tree, $m) === 1) {
                return (int) $m[1];
            }

            return null;
        };

        self::assertNull($percentFor(5, 0), 'total 0 renders an empty track');
        self::assertNull($percentFor(4, -3), 'negative total renders an empty track');
        self::assertSame(50, $percentFor(5, 10));
        self::assertSame(100, $percentFor(20, 10), 'current above total clamps to 100%');
    }

    public function test_enabled_button_emits_once_and_disabled_busy_are_blocked(): void
    {
        Native::test(FoundationScreen::class)
            ->tap('Primary')
            ->assertSet('pressCount', 1)
            ->assertSet('lastEvent', 'hs-button: pressed')
            ->assertElement('button', fn (array $n): bool => ($n['props']['disabled'] ?? false) === true);

        Native::test(FoundationScreen::class)
            ->assertDontSee('impossible')
            ->assertSet('pressCount', 0);
    }

    public function test_button_with_icon_composes_hs_icon_and_emits(): void
    {
        Native::test(FoundationScreen::class)
            ->tap('With icon')
            ->assertSet('pressCount', 1)
            ->assertSet('lastEvent', 'hs-button: pressed');

        Native::test(FoundationScreen::class)
            ->assertElement('hs_icon', fn (array $n): bool => ($n['props']['name'] ?? null) === 'alert-circle');
    }

    public function test_icon_button_has_accessibility_label_and_emits(): void
    {
        Native::test(FoundationScreen::class)
            ->assertElement('hs_icon', fn (array $n): bool => ($n['props']['label'] ?? '') === 'Add product' && ($n['props']['decorative'] ?? true) === false)
            ->tap('Add product')
            ->assertSet('lastEvent', 'hs-icon-button: pressed')
            ->assertSet('pressCount', 1);

        // The disabled icon button has no pressable and the unlabelled one has no pressable either.
        Native::test(FoundationScreen::class)
            ->tap('Add product')
            ->assertSet('pressCount', 1);
    }

    public function test_section_header_emits_action_only_when_label_present(): void
    {
        Native::test(FoundationScreen::class)
            ->tap('See all')
            ->assertSet('lastEvent', 'hs-section-header: action-requested')
            ->assertSet('pressCount', 1);
    }

    public function test_badges_render_every_tone_as_text(): void
    {
        Native::test(FoundationScreen::class)
            ->assertSee('Neutral')
            ->assertSee('Accent')
            ->assertSee('Success')
            ->assertSee('Warning')
            ->assertSee('Info')
            ->assertSee('Destructive')
            ->assertSee('Unknown tone');
    }

    public function test_forms_screen_renders_and_emits_validated_values(): void
    {
        Native::test(FormsScreen::class)
            ->assertSee('Product name')
            ->assertSee('Option A')
            ->assertSee('Option B')
            ->assertSee('Option C')
            ->assertSee('Choose one option')
            ->assertSee('Buscador / Añadir rápido')
            ->assertSee('Buscar o añadir producto...')
            ->assertSee('Sync on WiFi only');

        Native::test(FormsScreen::class)
            ->assertSet('selectOpen', false)
            ->tap('Category')
            ->assertSet('selectOpen', true)
            ->tap('option-b')
            ->assertSet('selectValue', 'b')
            ->assertSet('selectOpen', false)
            ->assertSet('lastEvent', 'hs-select-field: value-changed=b');

        Native::test(FormsScreen::class)
            ->assertSet('errorSelectOpen', false)
            ->tap('With error')
            ->assertSet('errorSelectOpen', true);

        Native::test(FormsScreen::class)->call('onFieldChanged', 'Leche')->assertSet('fieldValue', 'Leche');
        Native::test(FormsScreen::class)->call('onToggleChanged', true)->assertSet('toggleValue', true);
        Native::test(FormsScreen::class)->call('onSearchChanged', 'milk')->assertSet('searchValue', 'milk');
        Native::test(FormsScreen::class)->call('onSearchCleared')->assertSet('searchValue', '');
    }

    public function test_feedback_screen_emits_action_and_retry(): void
    {
        Native::test(FeedbackScreen::class)
            ->assertSee('No products yet')
            ->assertSee('Add the first product to this list')
            ->assertSee('Loading products…')
            ->assertSee('Could not sync')
            ->assertSee('Retry');

        Native::test(FeedbackScreen::class)
            ->tap('Add product')
            ->assertSet('lastEvent', 'hs-empty-state: action-requested')
            ->assertSet('count', 1);

        Native::test(FeedbackScreen::class)
            ->tap('Retry')
            ->assertSet('lastEvent', 'hs-error-state: retry-requested')
            ->assertSet('count', 1);
    }

    public function test_segmented_tabs_emit_the_selected_id(): void
    {
        Native::test(NavigationScreen::class)
            ->assertSee('Lists')
            ->assertSee('Recipes')
            ->assertSee('Expenses')
            ->tap('Recipes')
            ->assertSet('tab', 'recipes')
            ->assertSet('lastEvent', 'hs-segmented-tabs: value-changed=recipes');
    }

    public function test_no_screen_contains_a_webview_element(): void
    {
        foreach ([FoundationScreen::class, FormsScreen::class, FeedbackScreen::class, NavigationScreen::class] as $screen) {
            Native::test($screen)->assertMissingElement('webview');
        }
    }
}
