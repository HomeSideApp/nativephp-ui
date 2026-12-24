<?php

namespace Tests\Feature;

use App\NativeComponents\KitScreen;
use Native\Mobile\Testing\Native;
use Tests\TestCase;

final class KitScreenTest extends TestCase
{
    public function test_it_renders_every_t0_component(): void
    {
        Native::test(KitScreen::class)
            ->assertSee('Kit T0')
            ->assertSee('hs-avatar')
            ->assertSee('hs-multiselect')
            ->assertSee('hs-skeleton')
            ->assertSee('hs-spinner')
            ->assertSee('Editar lista semanal')
            ->assertSee('Abrir sheet')
            ->assertSee('Abrir confirmación (sheet)')
            ->assertSet('multiValues', ['debit-card'])
            ->assertMissingElement('webview');
    }

    public function test_multiselect_state_and_events(): void
    {
        Native::test(KitScreen::class)
            ->call('toggleMulti')
            ->assertSet('multiExpanded', true)
            ->assertSet('lastEvent', 'hs-multiselect: toggle-requested')
            ->call('setMultiSearch', 'bizu')
            ->assertSet('multiSearch', 'bizu')
            ->call('setMultiValues', ['bizum', 'debit-card'])
            ->assertSet('multiValues', ['bizum', 'debit-card'])
            ->call('clearMulti')
            ->assertSet('multiValues', [])
            ->assertSet('lastEvent', 'hs-multiselect: cleared')
            ->call('dismissMulti')
            ->assertSet('multiExpanded', false);
    }

    public function test_sheet_and_confirm_dialog_open_and_close(): void
    {
        Native::test(KitScreen::class)
            ->call('openSheet')
            ->assertSet('sheetVisible', true)
            ->call('saveSheet')
            ->assertSet('sheetVisible', false)
            ->assertSet('lastEvent', 'hs-bottom-actions: primary-requested')
            ->call('openConfirm')
            ->assertSet('confirmVisible', true)
            ->call('confirmDialog')
            ->assertSet('confirmVisible', false)
            ->assertSet('lastEvent', 'hs-confirm-dialog: confirmed');
    }

    public function test_centred_dialog_opens_and_saves(): void
    {
        Native::test(KitScreen::class)
            ->assertSet('dialogVisible', false)
            ->call('openDialog')
            ->assertSet('dialogVisible', true)
            ->call('setListIcon', 'home')
            ->assertSet('listIcon', 'home')
            ->call('saveDialog')
            ->assertSet('dialogVisible', false)
            ->assertSet('lastEvent', 'hs-dialog: saved Compra semanal');
    }
}
