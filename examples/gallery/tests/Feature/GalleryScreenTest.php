<?php

namespace Tests\Feature;

use App\NativeComponents\Gallery;
use HomeSide\NativeUi\Components\Foundation\Card;
use Native\Mobile\Testing\Native;
use Tests\TestCase;

final class GalleryScreenTest extends TestCase
{
    /** @param array<string, mixed> $node */
    private function countType(array $node, string $type): int
    {
        $count = ($node['type'] ?? null) === $type ? 1 : 0;

        foreach ($node['children'] ?? [] as $child) {
            if (is_array($child)) {
                $count += $this->countType($child, $type);
            }
        }

        return $count;
    }

    public function test_gallery_renders_every_card_state(): void
    {
        Native::test(Gallery::class)
            ->assertSee('HomeSide UI Gallery')
            ->assertSee('Filled card')
            ->assertSee('Outlined card')
            ->assertSee('Title only')
            ->assertSee('Disabled card')
            ->assertSee('Last event: none (0)')
            ->assertSet('lastEvent', 'none')
            ->assertSet('pressCount', 0);
    }

    public function test_only_enabled_cards_are_pressable(): void
    {
        $component = Native::test(Gallery::class);

        // Three enabled cards (filled, outlined, title only); the disabled one
        // renders as static text so it cannot be pressed at all.
        $this->assertSame(3, $this->countType($component->tree(), 'pressable'));
    }

    public function test_pressing_an_enabled_card_updates_state_exactly_once(): void
    {
        Native::test(Gallery::class)
            ->tap('Filled card')
            ->assertSet('lastEvent', 'hs-card: pressed')
            ->assertSet('pressCount', 1)
            ->assertSee('Last event: hs-card: pressed (1)');
    }

    public function test_card_renders_title_and_subtitle_in_the_wire_tree(): void
    {
        Native::test(Card::class)
            ->set('title', 'Productos')
            ->set('subtitle', 'Pendiente de sincronizar')
            ->assertSee('Productos')
            ->assertSee('Pendiente de sincronizar')
            ->assertElement('pressable');
    }

    public function test_card_with_unknown_variant_falls_back_to_filled(): void
    {
        Native::test(Card::class)
            ->set('title', 'Fallback')
            ->set('variant', 'does-not-exist')
            ->assertSee('Fallback')
            ->assertElement('column');
    }

    public function test_card_method_ignores_press_when_disabled(): void
    {
        Native::test(Card::class)
            ->set('title', 'Disabled')
            ->set('disabled', true)
            ->assertMissingElement('pressable')
            ->call('requestPress')
            ->assertNotDispatched('pressed');
    }
}
