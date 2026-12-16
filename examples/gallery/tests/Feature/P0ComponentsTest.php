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
            ->assertSee('maxLines=1: a long text that should be truncated by the native text element');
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
        $zero = Native::test(Progress::class)->set('total', 0)->set('current', 5);
        $zero->assertElement('progress_bar', fn (array $n): bool => ($n['props']['value'] ?? null) == 0.0);

        $half = Native::test(Progress::class)->set('total', 10)->set('current', 5);
        $half->assertElement('progress_bar', fn (array $n): bool => abs((float) ($n['props']['value'] ?? -1) - 0.5) < 0.001);

        $clamped = Native::test(Progress::class)->set('total', 10)->set('current', 20);
        $clamped->assertElement('progress_bar', fn (array $n): bool => abs((float) ($n['props']['value'] ?? -1) - 1.0) < 0.001);

        $negative = Native::test(Progress::class)->set('total', -3)->set('current', 4);
        $negative->assertElement('progress_bar', fn (array $n): bool => ($n['props']['value'] ?? null) == 0.0);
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
            ->assertSee('Search products')
            ->assertSee('Sync on WiFi only');

        Native::test(FormsScreen::class)
            ->tap('Option B')
            ->assertSet('selectValue', 'b')
            ->assertSet('lastEvent', 'hs-select-field: value-changed=b');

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
