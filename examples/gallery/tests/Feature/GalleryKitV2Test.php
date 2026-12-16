<?php

namespace Tests\Feature;

use App\NativeComponents\FeedbackScreen;
use App\NativeComponents\FormsScreen;
use App\NativeComponents\FoundationScreen;
use App\NativeComponents\NavigationScreen;
use Native\Mobile\Testing\Native;
use Tests\TestCase;

final class GalleryKitV2Test extends TestCase
{
    public function test_outline_button_fab_and_icon_button_variants(): void
    {
        Native::test(FoundationScreen::class)
            ->assertSee('Outline')
            ->tap('Outline')
            ->assertSet('lastEvent', 'hs-button: pressed')
            ->tap('Editar')
            ->assertSet('lastEvent', 'hs-icon-button: pressed');
    }

    public function test_badges_support_dot_and_the_new_tones(): void
    {
        Native::test(FoundationScreen::class)
            ->assertSee('Activo')
            ->assertSee('Lácteos')
            ->assertSee('Pendiente');
    }

    public function test_selected_card_with_icon(): void
    {
        Native::test(FoundationScreen::class)
            ->assertSee('Casa (Hogar activo)')
            ->assertElement('hs_icon', fn (array $n): bool => ($n['props']['name'] ?? null) === 'home');
    }

    public function test_accordion_header_toggles_the_consumer_panel(): void
    {
        Native::test(FoundationScreen::class)
            ->assertSee('Invitar miembro')
            ->tap('Miembros del hogar')
            ->assertSet('membersExpanded', false)
            ->assertDontSee('Invitar miembro')
            ->tap('Miembros del hogar')
            ->assertSet('membersExpanded', true)
            ->assertSee('Invitar miembro');

        Native::test(FoundationScreen::class)
            ->assertDontSee('Cambios en la lista · Activado')
            ->tap('Notificaciones')
            ->assertSee('Cambios en la lista · Activado');
    }

    public function test_checkbox_row_emits_the_domain_id_on_toggle(): void
    {
        Native::test(FormsScreen::class)
            ->assertSee('Comprado')
            ->assertSee('Producto de la lista')
            ->call('onBoughtToggled', 'item-1')
            ->assertSet('bought', false)
            ->assertSet('lastEvent', 'hs-checkbox-row: toggle-requested=item-1');
    }

    public function test_stepper_clamps_between_min_and_max(): void
    {
        Native::test(FormsScreen::class)
            ->assertSee('Raciones / Cantidad')
            ->tap('increment')
            ->assertSet('quantity', 5)
            ->tap('decrement')
            ->assertSet('quantity', 4);

        // At the max the increment pressable disappears (cannot go past 10).
        Native::test(FormsScreen::class)
            ->set('quantity', 10)
            ->assertMissingElement('pressable', fn (array $n): bool => ($n['props']['ref'] ?? null) === 'increment');
    }

    public function test_color_picker_validates_and_emits_hex(): void
    {
        Native::test(FormsScreen::class)
            ->tap('Azul')
            ->assertSet('categoryColor', '#42A5F5')
            ->tap('Rojo')
            ->assertSet('categoryColor', '#EF5350')
            ->assertSet('lastEvent', 'hs-color-picker: value-changed=#EF5350')
            ->assertMissingElement('pressable', fn (array $n): bool => ($n['props']['ref'] ?? null) === 'Inválido');
    }

    public function test_select_field_opens_popover_and_picks_an_option(): void
    {
        Native::test(FormsScreen::class)
            ->assertSet('selectOpen', false)
            ->tap('Category')
            ->assertSet('selectOpen', true)
            ->tap('option-b')
            ->assertSet('selectValue', 'b')
            ->assertSet('selectOpen', false)
            ->assertSet('lastEvent', 'hs-select-field: value-changed=b');

        Native::test(FormsScreen::class)
            ->tap('With error')
            ->assertSet('errorSelectOpen', true);
    }

    public function test_date_field_opens_the_calendar_and_picks_a_day(): void
    {
        Native::test(FormsScreen::class)
            ->assertSee('16 dic 2026')
            ->assertSee('Diciembre 2026')
            ->assertSet('dateOpen', false)
            ->tap('date-trigger')
            ->assertSet('dateOpen', true)
            ->tap('day-2026-12-20')
            ->assertSet('date', '2026-12-20')
            ->assertSet('dateOpen', false)
            ->assertSet('lastEvent', 'hs-date-field: value-changed=2026-12-20');
    }

    public function test_date_field_navigates_months_with_wrapping(): void
    {
        Native::test(FormsScreen::class)
            ->tap('date-next')
            ->assertSet('viewMonth', 1)
            ->assertSet('viewYear', 2027)
            ->assertSee('Enero 2027')
            ->tap('date-prev')
            ->assertSet('viewMonth', 12)
            ->assertSet('viewYear', 2026)
            ->assertSee('Diciembre 2026')
            ->tap('date-prev')
            ->assertSet('viewMonth', 11)
            ->assertSet('viewYear', 2026);
    }

    public function test_date_field_month_year_picker(): void
    {
        Native::test(FormsScreen::class)
            ->tap('date-trigger')
            ->tap('date-ym-toggle')
            ->assertSee('Mes')
            ->assertSee('Año')
            ->assertSee('Ver días')
            ->assertSee('2036')
            ->tap('ym-month-3')
            ->assertSet('viewMonth', 3)
            ->tap('ym-year-2027')
            ->assertSet('viewYear', 2027)
            ->assertSee('Marzo 2027')
            ->tap('foot-done')
            ->assertSet('dateOpen', true)
            ->assertSee('Listo')
            ->tap('foot-done')
            ->assertSet('dateOpen', false);
    }

    public function test_date_field_quick_actions_close_the_calendar(): void
    {
        Native::test(FormsScreen::class)
            ->tap('date-quick-today')
            ->assertSet('date', date('Y-m-d'))
            ->assertSet('dateOpen', false);

        Native::test(FormsScreen::class)
            ->tap('date-trigger')
            ->tap('foot-yesterday')
            ->assertSet('date', date('Y-m-d', strtotime('-1 day')))
            ->assertSet('dateOpen', false);
    }

    public function test_field_supports_suffix_and_multiline(): void
    {
        Native::test(FormsScreen::class)
            ->assertSee('Amount')
            ->assertSee('Notes')
            ->assertSee('Extra details');
    }

    public function test_segmented_tabs_render_option_icons(): void
    {
        Native::test(NavigationScreen::class)
            ->assertElement('hs_icon', fn (array $n): bool => ($n['props']['name'] ?? null) === 'layout-grid')
            ->assertElement('hs_icon', fn (array $n): bool => ($n['props']['name'] ?? null) === 'wallet');
    }

    public function test_wizard_stepper_jumps_and_moves_the_current_step(): void
    {
        Native::test(NavigationScreen::class)
            ->assertSee('1. Datos')
            ->assertSee('5. Rev.')
            ->assertSet('wizardIndex', 1)
            ->tap('step-utensils')
            ->assertSet('wizardStep', 'utensils')
            ->assertSet('wizardIndex', 2)
            ->assertSet('lastEvent', 'hs-wizard-stepper: step-requested=utensils');
    }

    public function test_confirm_dialog_confirm_and_dismiss(): void
    {
        Native::test(FeedbackScreen::class)
            ->assertSet('dialogVisible', false)
            ->tap('Open confirm dialog')
            ->assertSet('dialogVisible', true)
            ->assertElement('modal', fn (array $n): bool => ($n['props']['visible'] ?? false) === true)
            ->tap('Eliminar')
            ->assertSet('dialogVisible', false)
            ->assertSet('lastEvent', 'hs-confirm-dialog: confirmed')
            ->assertSet('count', 1);

        Native::test(FeedbackScreen::class)
            ->tap('Open confirm dialog')
            ->tap('Cancelar')
            ->assertSet('dialogVisible', false)
            ->assertSet('lastEvent', 'hs-confirm-dialog: dismissed');
    }

    public function test_no_v2_screen_contains_a_webview(): void
    {
        foreach ([FoundationScreen::class, FormsScreen::class, FeedbackScreen::class, NavigationScreen::class] as $screen) {
            Native::test($screen)->assertMissingElement('webview');
        }
    }
}
