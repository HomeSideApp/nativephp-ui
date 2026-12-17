<?php

namespace Tests\Feature;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;
use Native\Mobile\Testing\Native;
use Tests\TestCase;

require_once dirname(__DIR__, 4).'/src/Components/Shopping/ProductTile.php';
require_once dirname(__DIR__, 4).'/src/Components/Shopping/RecentProductChip.php';

final class VerifierFallbackProbeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $compiled = sys_get_temp_dir().'/verifier-compiled-views';
        if (! is_dir($compiled)) {
            mkdir($compiled, 0777, true);
        }
        config(['view.compiled' => $compiled]);
        view()->addLocation(dirname(__DIR__, 2).'/resources/views');
        view()->replaceNamespace('homeside-ui', [dirname(__DIR__, 4).'/resources/views']);
    }

    /** @param array<string,mixed> $params */
    private function screen(array $params): array
    {
        return Native::test(VerifierFallbackScreen::class, $params)->tree();
    }

    private function texts(array $node, array &$out): void
    {
        foreach (['text', 'content', 'label', 'title', 'body', 'placeholder', 'alt'] as $k) {
            if (isset($node['props'][$k]) && is_string($node['props'][$k])) {
                $out[] = $node['props'][$k];
            }
        }
        foreach ($node['children'] ?? [] as $child) {
            if (is_array($child)) {
                $this->texts($child, $out);
            }
        }
    }

    private function nodes(array $node, string $type, array &$out): void
    {
        if (($node['type'] ?? null) === $type) {
            $out[] = $node;
        }
        foreach ($node['children'] ?? [] as $child) {
            if (is_array($child)) {
                $this->nodes($child, $type, $out);
            }
        }
    }

    /** @param array<string,mixed> $params @return array<string,mixed> */
    private function one(string $kind, array $params = []): array
    {
        return $this->screen(['kind' => $kind, ...$params]);
    }

    private function hasExactText(array $tree, string $needle): bool
    {
        $texts = [];
        $this->texts($tree, $texts);

        return in_array($needle, $texts, true);
    }

    public function test_default_icon_is_still_shopping_basket(): void
    {
        foreach (['tile', 'chip'] as $kind) {
            $tree = $this->one($kind, ['title' => 'Leche']);
            $icons = [];
            $this->nodes($tree, 'hs_icon', $icons);
            self::assertTrue(in_array('shopping-basket', array_map(fn ($n) => $n['props']['name'] ?? null, $icons), true), $kind.' default icon');
            self::assertFalse($this->hasExactText($tree, 'L'), $kind.' must not show initial with default icon');
        }
    }

    public function test_empty_icon_renders_uppercase_initial_and_single_multibyte_titles(): void
    {
        foreach (['tile', 'chip'] as $kind) {
            $plain = $this->one($kind, ['title' => 'Piñones', 'icon' => '']);
            self::assertTrue($this->hasExactText($plain, 'P'), $kind.' basic initial');
            $icons = [];
            $this->nodes($plain, 'hs_icon', $icons);
            self::assertSame([], $icons, $kind.' no icon node for initial');

            $single = $this->one($kind, ['title' => 'a', 'icon' => '']);
            self::assertTrue($this->hasExactText($single, 'A'), $kind.' single-char initial');

            $multi = $this->one($kind, ['title' => 'ñandú', 'icon' => '']);
            self::assertTrue($this->hasExactText($multi, 'Ñ'), $kind.' multibyte initial');

            $blank = $this->one($kind, ['title' => '   ', 'icon' => '']);
            self::assertTrue($this->hasExactText($blank, '?'), $kind.' blank title marker');
        }
    }

    public function test_only_empty_string_triggers_initial_whitespace_keeps_icon_resolution(): void
    {
        foreach (['tile', 'chip'] as $kind) {
            $tree = $this->one($kind, ['title' => 'Arroz', 'icon' => '   ']);
            $icons = [];
            $this->nodes($tree, 'hs_icon', $icons);
            $names = array_map(fn ($n) => $n['props']['name'] ?? null, $icons);
            self::assertContains('alert-circle', $names, $kind.' whitespace icon should keep baseline fallback glyph, not initial');
            self::assertFalse($this->hasExactText($tree, 'A'), $kind.' whitespace icon must not trigger initial');
        }
    }

    public function test_image_branch_precedes_icon_and_initial(): void
    {
        foreach (['tile', 'chip'] as $kind) {
            $tree = $this->one($kind, ['title' => 'Queso', 'icon' => '', 'imageSource' => 'https://example.test/queso.png']);
            $images = [];
            $this->nodes($tree, 'image', $images);
            self::assertNotEmpty($images, $kind.' image node');
            self::assertSame('https://example.test/queso.png', $images[0]['props']['src'] ?? null);
            self::assertFalse($this->hasExactText($tree, 'Q'), $kind.' image branch must not show initial');
        }
    }

    public function test_disabled_branch_renders_initial_when_icon_empty_and_no_pressable(): void
    {
        foreach (['tile', 'chip'] as $kind) {
            $tree = $this->one($kind, ['title' => 'Uva', 'icon' => '', 'disabled' => true]);
            self::assertTrue($this->hasExactText($tree, 'U'), $kind.' disabled initial');
            $press = [];
            $this->nodes($tree, 'pressable', $press);
            self::assertSame([], $press, $kind.' disabled must have no pressable');
        }
    }
}

final class VerifierFallbackScreen extends NativeComponent
{
    public string $kind = 'tile';

    public string $title = '';

    public ?string $icon = null;

    public string $imageSource = '';

    public bool $disabled = false;

    public string $itemId = 'probe-item';

    public string $categoryColor = '#42A5F5';

    public function mount(): void
    {
        foreach (['kind', 'title', 'icon', 'imageSource', 'itemId', 'categoryColor'] as $key) {
            $value = $this->param($key);
            if ($value !== null) {
                $this->{$key} = (string) $value;
            }
        }
        $this->disabled = (bool) $this->param('disabled', false);
    }

    public function render(): View
    {
        return view('native.verifier-fallback', [
            'kind' => $this->kind,
            'title' => $this->title,
            'icon' => $this->icon,
            'imageSource' => $this->imageSource,
            'disabled' => $this->disabled,
            'itemId' => $this->itemId,
            'categoryColor' => $this->categoryColor,
        ]);
    }
}
