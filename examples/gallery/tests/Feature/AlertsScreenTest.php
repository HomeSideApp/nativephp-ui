<?php

namespace Tests\Feature;

use App\NativeComponents\AlertsScreen;
use Native\Mobile\Testing\Native;
use Tests\TestCase;

final class AlertsScreenTest extends TestCase
{
    public function test_it_renders_the_four_toast_tones(): void
    {
        Native::test(AlertsScreen::class)
            ->assertSee('Alertas y notificaciones')
            ->assertSee('Probar estados')
            ->assertSee('Producto añadido')
            ->assertSee('Elemento eliminado')
            ->assertSee('Sin conexión')
            ->assertSee('No se pudo guardar')
            ->assertSee('Deshacer')
            ->assertSee('Reintentar')
            ->assertSet('nextId', 5)
            ->assertMissingElement('webview');
    }

    public function test_spawn_adds_a_toast_of_each_tone(): void
    {
        Native::test(AlertsScreen::class)
            ->tap('Creado')
            ->assertSet('nextId', 6);

        Native::test(AlertsScreen::class)
            ->tap('Eliminado')
            ->assertSet('nextId', 6);

        Native::test(AlertsScreen::class)
            ->tap('Sin conexión')
            ->assertSet('nextId', 6);

        Native::test(AlertsScreen::class)
            ->tap('Error')
            ->assertSet('nextId', 6);
    }

    public function test_undo_dismisses_and_spawns_success(): void
    {
        Native::test(AlertsScreen::class)
            ->tap('Deshacer')
            ->assertSet('nextId', 6)
            ->assertSee('hs-toast: undo #');
    }

    public function test_retry_dismisses_and_spawns_a_warning(): void
    {
        Native::test(AlertsScreen::class)
            ->tap('Reintentar')
            ->assertSet('nextId', 6)
            ->assertSee('hs-toast: retry #');
    }

    public function test_dismiss_removes_only_the_target_toast(): void
    {
        $component = Native::test(AlertsScreen::class);
        $before = count($component->get('toasts'));

        $component->call('dismissToast', 1);

        self::assertSame($before - 1, count($component->get('toasts')));
        self::assertStringContainsString('hs-toast: dismissed #1', (string) $component->get('lastEvent'));
    }

    public function test_reset_restores_the_default_stack(): void
    {
        Native::test(AlertsScreen::class)
            ->call('dismissToast', 1)
            ->call('dismissToast', 2)
            ->tap('Restablecer')
            ->assertSet('nextId', 5);
    }
}
