<?php

declare(strict_types=1);

namespace HomeSide\NativeUi\Tests\Contracts;

use HomeSide\NativeUi\Blade\OverlayPanel as OverlayPanelBlade;
use HomeSide\NativeUi\Elements\OverlayPanel as OverlayPanelElement;
use Native\Mobile\Edge\CallbackRegistry;
use Native\Mobile\Edge\Components\Native\NativeBladeComponent;
use Native\Mobile\Edge\Element;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

final class OverlayPanelContractTest extends TestCase
{
    private function root(): string
    {
        return dirname(__DIR__, 2);
    }

    public function test_manifest_declares_the_overlay_panel_container_android_only(): void
    {
        $manifest = json_decode((string) file_get_contents($this->root().'/nativephp.json'), true, 512, JSON_THROW_ON_ERROR);

        $entry = null;
        foreach ($manifest['components'] as $component) {
            if ($component['type'] === 'hs_overlay_panel') {
                $entry = $component;
            }
        }

        self::assertNotNull($entry, 'hs_overlay_panel missing from nativephp.json');
        self::assertSame('HomeSide\\NativeUi\\Elements\\OverlayPanel', $entry['element']);
        self::assertSame('HomeSide\\NativeUi\\Blade\\OverlayPanel', $entry['blade']);
        self::assertSame('cloud.homeside.plugins.ui.OverlayPanelRenderer', $entry['android_renderer']);
        self::assertFalse($entry['self_closing']);
        self::assertSame([], $entry['element_events']);
        self::assertArrayNotHasKey('ios_renderer', $entry);

        self::assertTrue(is_subclass_of($entry['element'], Element::class));
        self::assertTrue(is_subclass_of($entry['blade'], NativeBladeComponent::class));
    }

    public function test_blade_component_is_a_container(): void
    {
        $blade = (new ReflectionClass(OverlayPanelBlade::class))->newInstanceWithoutConstructor();
        $selfClosing = (new ReflectionClass(OverlayPanelBlade::class))->getProperty('isSelfClosing');
        self::assertFalse($selfClosing->getValue($blade), 'the overlay panel takes children');
    }

    public function test_element_registers_the_dismiss_callback_and_clamps_radii(): void
    {
        $element = new OverlayPanelElement;
        $element->applyAttributes(['visible' => true, 'corner-top' => 99, 'corner-bottom' => -5]);

        $registry = new CallbackRegistry;
        $element->onDismiss('dismiss');
        $props = (new \ReflectionMethod($element, 'resolveProps'))->invoke($element, $registry);

        self::assertTrue($props['visible']);
        self::assertSame(32, $props['corner_top']);
        self::assertSame(0, $props['corner_bottom']);
        self::assertIsInt($props['on_dismiss']);
        self::assertNotSame(0, $props['on_dismiss']);
    }

    public function test_renderer_attaches_at_the_anchor_bottom_without_a_gap_and_renders_children(): void
    {
        $source = (string) file_get_contents($this->root().'/resources/android/OverlayPanelRenderer.kt');

        self::assertStringContainsString('package cloud.homeside.plugins.ui', $source);
        self::assertStringContainsString('object OverlayPanelRenderer', $source);
        self::assertStringContainsString('fun Render(node: NativeUINode, modifier: Modifier)', $source);
        self::assertStringContainsString('Popup(', $source);
        self::assertStringContainsString('anchorBounds.bottom', $source);
        self::assertStringContainsString('anchorBounds.left', $source);
        self::assertStringNotContainsString('+ 8', $source, 'no gap at the joint');
        self::assertStringContainsString('node.children.forEach', $source);
        self::assertStringContainsString('sendSheetDismissEvent', $source);
        self::assertStringNotContainsString('WebView', $source);
    }
}
