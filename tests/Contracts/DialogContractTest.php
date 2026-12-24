<?php

declare(strict_types=1);

namespace HomeSide\NativeUi\Tests\Contracts;

use HomeSide\NativeUi\Blade\Dialog as DialogBlade;
use HomeSide\NativeUi\Elements\Dialog as DialogElement;
use Native\Mobile\Edge\CallbackRegistry;
use Native\Mobile\Edge\Components\Native\NativeBladeComponent;
use Native\Mobile\Edge\Element;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionMethod;

final class DialogContractTest extends TestCase
{
    private function root(): string
    {
        return dirname(__DIR__, 2);
    }

    public function test_manifest_declares_the_dialog_container_android_only(): void
    {
        $manifest = json_decode((string) file_get_contents($this->root().'/nativephp.json'), true, 512, JSON_THROW_ON_ERROR);

        $entry = null;
        foreach ($manifest['components'] as $component) {
            if ($component['type'] === 'hs_dialog') {
                $entry = $component;
            }
        }

        self::assertNotNull($entry, 'hs_dialog missing from nativephp.json');
        self::assertSame(DialogElement::class, $entry['element']);
        self::assertSame(DialogBlade::class, $entry['blade']);
        self::assertSame('cloud.homeside.plugins.ui.DialogRenderer', $entry['android_renderer']);
        self::assertFalse($entry['self_closing']);
        self::assertArrayNotHasKey('ios_renderer', $entry);
        self::assertTrue(is_subclass_of($entry['element'], Element::class));
        self::assertTrue(is_subclass_of($entry['blade'], NativeBladeComponent::class));
    }

    public function test_blade_component_is_a_container(): void
    {
        $blade = (new ReflectionClass(DialogBlade::class))->newInstanceWithoutConstructor();
        $selfClosing = (new ReflectionClass(DialogBlade::class))->getProperty('isSelfClosing');
        self::assertFalse($selfClosing->getValue($blade), 'the dialog takes children');
    }

    public function test_element_clamps_its_props_and_registers_dismiss(): void
    {
        $element = new DialogElement;
        $element->applyAttributes(['visible' => true, 'corner-radius' => 99, 'scrim-opacity' => -4]);
        $element->onDismiss('dismiss');

        $registry = new CallbackRegistry;
        $props = (new ReflectionMethod($element, 'resolveProps'))->invoke($element, $registry);

        self::assertTrue($props['visible']);
        self::assertTrue($props['dismissible']);
        self::assertSame(32, $props['corner_radius']);
        self::assertSame(0, $props['scrim_opacity']);
        self::assertArrayHasKey('on_dismiss', $props);
    }

    public function test_renderer_draws_a_centred_card_over_a_scrim_without_webview(): void
    {
        $source = (string) file_get_contents($this->root().'/resources/android/DialogRenderer.kt');

        self::assertStringContainsString('Dialog(', $source);
        self::assertStringContainsString('Alignment.Center', $source);
        self::assertStringContainsString('RoundedCornerShape(radius)', $source);
        self::assertStringContainsString('Color.Black.copy(alpha = scrimAlpha)', $source);
        self::assertStringContainsString('padding(horizontal = 20.dp)', $source);
        self::assertStringContainsString('RenderNode(child)', $source);
        self::assertStringNotContainsString('WebView', $source);
    }

    public function test_confirm_dialog_is_a_centred_dialog_not_a_sheet(): void
    {
        $blade = (string) file_get_contents($this->root().'/resources/views/components/feedback/confirm-dialog.blade.php');

        self::assertStringContainsString('<native:hs-dialog', $blade);
        self::assertStringNotContainsString('native:bottom-sheet', $blade);
        self::assertStringNotContainsString('native:modal', $blade);
    }
}
