<?php

namespace Tests\Feature;

use App\NativeComponents\ShoppingScreen;
use Native\Mobile\Testing\Native;
use Tests\TestCase;

final class ShoppingContractTest extends TestCase
{
    private function collectText(array $node, array &$out): void
    {
        foreach (['text', 'label', 'title', 'subtitle', 'placeholder', 'value', 'alt', 'a11y_label', 'a11y_hint', 'headline', 'supporting', 'overline', 'heading'] as $k) {
            if (isset($node['props'][$k]) && is_string($node['props'][$k])) {
                $out[] = $node['props'][$k];
            }
        }
        if (isset($node['text']) && is_string($node['text'])) {
            $out[] = $node['text'];
        }
        foreach ($node['children'] ?? [] as $child) {
            if (is_array($child)) {
                $this->collectText($child, $out);
            }
        }
    }

    private function findByRef(array $node, string $ref): ?array
    {
        if (($node['props']['ref'] ?? null) === $ref) {
            return $node;
        }
        foreach ($node['children'] ?? [] as $child) {
            if (is_array($child)) {
                $found = $this->findByRef($child, $ref);
                if ($found !== null) {
                    return $found;
                }
            }
        }

        return null;
    }

    public function test_default_list_card_keeps_empty_state_and_zero_percent(): void
    {
        Native::test(ShoppingScreen::class)
            ->assertSee('Lista vacía')
            ->assertSee('0%');
    }

    public function test_category_header_shows_positive_count_and_hides_zero(): void
    {
        $node = $this->findByRef(Native::test(ShoppingScreen::class)->tree(), 'verduras');
        self::assertNotNull($node);
        $texts = [];
        $this->collectText($node, $texts);
        self::assertContains('2', $texts);

        $zero = Native::test(ShoppingScreen::class)->set('categories', [
            'sinitems' => ['id' => 'sinitems', 'title' => 'Vacía', 'tint' => '', 'expanded' => true],
        ]);
        $node = $this->findByRef($zero->tree(), 'sinitems');
        self::assertNotNull($node);
        $texts = [];
        $this->collectText($node, $texts);
        self::assertContains('Vacía', $texts);
        self::assertNotContains('0', $texts);
    }
}
