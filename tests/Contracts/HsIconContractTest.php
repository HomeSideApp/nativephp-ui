<?php

declare(strict_types=1);

namespace HomeSide\NativeUi\Tests\Contracts;

use HomeSide\NativeUi\Support\Icon\IconCatalog;
use PHPUnit\Framework\TestCase;

final class HsIconContractTest extends TestCase
{
    private function root(): string
    {
        return dirname(__DIR__, 2);
    }

    /** @return array<string, mixed> */
    private function manifest(): array
    {
        return json_decode((string) file_get_contents($this->root().'/nativephp.json'), true, 512, JSON_THROW_ON_ERROR);
    }

    public function test_manifest_declares_hs_icon_android_only_without_events(): void
    {
        $component = $this->manifest()['components'][0];

        self::assertSame('hs_icon', $component['type']);
        self::assertSame('HomeSide\\NativeUi\\Elements\\HsIcon', $component['element']);
        self::assertSame('HomeSide\\NativeUi\\Blade\\HsIcon', $component['blade']);
        self::assertSame('cloud.homeside.plugins.ui.HsIconRenderer', $component['android_renderer']);
        self::assertSame([], $component['element_events']);
        self::assertArrayNotHasKey('ios_renderer', $component, 'no iOS renderer may be declared before one exists');

        self::assertTrue(class_exists($component['element']));
        self::assertTrue(class_exists($component['blade']));
    }

    public function test_renderer_class_declares_the_manifest_package(): void
    {
        $component = $this->manifest()['components'][0];
        $fqn = $component['android_renderer'];
        $class = substr($fqn, strrpos($fqn, '.') + 1);
        $package = substr($fqn, 0, strrpos($fqn, '.'));

        $source = (string) file_get_contents($this->root().'/resources/android/HsIconRenderer.kt');

        self::assertStringContainsString('package '.$package, $source);
        self::assertStringContainsString('object '.$class, $source);
        self::assertStringContainsString('@Composable', $source);
        self::assertStringContainsString('fun Render(node: NativeUINode, modifier: Modifier)', $source);
        self::assertStringContainsString('PathParser', $source);
        self::assertStringNotContainsString('WebView', $source);
    }

    public function test_generated_kotlin_catalog_matches_the_json_catalog(): void
    {
        $source = (string) file_get_contents($this->root().'/resources/android/HsIconCatalog.kt');
        $names = IconCatalog::names();

        self::assertStringContainsString('const val FALLBACK = "'.IconCatalog::fallback().'"', $source);

        foreach ($names as $name) {
            self::assertStringContainsString('"'.$name.'" to listOf(', $source, "{$name} missing from HsIconCatalog.kt");
        }

        self::assertSame(count($names), substr_count($source, '" to listOf('));
    }

    public function test_no_ios_swift_renderer_is_shipped(): void
    {
        self::assertDirectoryDoesNotExist($this->root().'/resources/ios');
    }
}
