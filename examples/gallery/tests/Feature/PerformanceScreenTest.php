<?php

namespace Tests\Feature;

use App\NativeComponents\PerformanceScreen;
use Native\Mobile\Testing\Native;
use Tests\TestCase;

final class PerformanceScreenTest extends TestCase
{
    public function test_it_renders_100_items_by_default_in_grid_mode(): void
    {
        Native::test(PerformanceScreen::class)
            ->assertSee('Performance · 100')
            ->assertSee('Producto 1')
            ->assertSee('Producto 100')
            ->assertDontSee('Producto 101')
            ->assertSet('mode', 'grid');
    }

    public function test_it_renders_500_and_1000_items_in_list_and_grid_modes(): void
    {
        foreach ([500, 1000] as $count) {
            foreach (['list', 'grid'] as $mode) {
                $started = microtime(true);
                $component = Native::test(PerformanceScreen::class)
                    ->set('count', $count)
                    ->set('mode', $mode);
                $tree = json_encode($component->tree());

                self::assertStringContainsString('Producto '.$count, $tree);
                self::assertStringNotContainsString('Producto '.($count + 1), $tree);
                // Tree construction must stay linear-ish for the synthetic fixture
                // (loose ceiling, just catches accidental O(n^2) regressions).
                self::assertLessThan(10.0, microtime(true) - $started, "{$mode} {$count} too slow");
            }
        }
    }

    public function test_tapping_an_item_reports_its_index(): void
    {
        Native::test(PerformanceScreen::class)
            ->set('count', 100)
            ->call('tapItem', 42)
            ->assertSet('lastEvent', 'perf: tap=42');
    }
}
