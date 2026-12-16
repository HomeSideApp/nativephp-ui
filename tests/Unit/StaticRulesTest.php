<?php

declare(strict_types=1);

namespace HomeSide\NativeUi\Tests\Unit;

use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * Architecture and policy rules that must hold for the whole package.
 */
final class StaticRulesTest extends TestCase
{
    private function packageRoot(): string
    {
        return dirname(__DIR__, 2);
    }

    /** @return list<string> */
    private function files(string $relativeDir, array $extensions): array
    {
        $dir = $this->packageRoot().'/'.$relativeDir;
        if (! is_dir($dir)) {
            return [];
        }

        $files = [];
        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
        foreach ($iterator as $file) {
            if (! $file->isFile()) {
                continue;
            }
            if (in_array($file->getExtension(), $extensions, true)) {
                $files[] = $file->getPathname();
            }
        }

        sort($files);

        return $files;
    }

    public function test_src_never_uses_application_or_domain_classes(): void
    {
        $forbidden = ['App\\', 'Illuminate\\Support\\Facades\\Http', 'Illuminate\\Support\\Facades\\Auth', 'Illuminate\\Support\\Facades\\DB', 'Eloquent'];
        $violations = [];

        foreach ($this->files('src', ['php']) as $file) {
            $contents = file_get_contents($file);
            foreach ($forbidden as $needle) {
                if (str_contains($contents, $needle)) {
                    $violations[] = $file.': '.$needle;
                }
            }
        }

        self::assertSame([], $violations);
    }

    public function test_views_and_sources_never_reference_a_webview(): void
    {
        $violations = [];
        $files = array_merge($this->files('src', ['php']), $this->files('resources/views', ['blade.php', 'php']));

        foreach ($files as $file) {
            $contents = file_get_contents($file);
            if (preg_match('/webview|WKWebView|android\.webkit/i', $contents) === 1) {
                $violations[] = $file;
            }
        }

        self::assertSame([], $violations);
    }

    public function test_views_never_fetch_remote_resources(): void
    {
        $violations = [];

        foreach ($this->files('resources/views', ['blade.php', 'php']) as $file) {
            $contents = file_get_contents($file);
            if (preg_match('#https?://#i', $contents) === 1) {
                $violations[] = $file;
            }
        }

        self::assertSame([], $violations);
    }

    public function test_manifest_declares_only_implemented_renderers(): void
    {
        $manifest = json_decode((string) file_get_contents($this->packageRoot().'/nativephp.json'), true, 512, JSON_THROW_ON_ERROR);

        self::assertSame('HomeSideUi', $manifest['namespace']);
        self::assertSame(['android'], $manifest['platforms']);
        self::assertSame(29, $manifest['android']['min_version']);
        self::assertArrayHasKey('ios', $manifest);
        self::assertArrayHasKey('min_version', $manifest['ios']);

        foreach ($manifest['components'] as $component) {
            self::assertArrayHasKey('type', $component);
            self::assertArrayHasKey('element', $component);
            self::assertArrayHasKey('blade', $component);
            self::assertTrue(
                ! empty($component['android_renderer']) || ! empty($component['ios_renderer']),
                'Every manifest component needs at least one renderer.'
            );
            if (! empty($component['ios_renderer'])) {
                self::fail('No iOS renderer may be declared before one exists and compiles.');
            }
        }
    }

    public function test_composer_manifest_is_consistent(): void
    {
        $composer = json_decode((string) file_get_contents($this->packageRoot().'/composer.json'), true, 512, JSON_THROW_ON_ERROR);

        self::assertSame('homeside/nativephp-ui', $composer['name']);
        self::assertContains($composer['type'], ['nativephp-plugin', 'nativephp-ui-plugin']);
        self::assertSame('nativephp.json', $composer['extra']['nativephp']['manifest']);
        self::assertSame(
            ['HomeSide\\NativeUi\\HomeSideUiServiceProvider'],
            $composer['extra']['laravel']['providers']
        );
        self::assertArrayHasKey('HomeSide\\NativeUi\\', $composer['autoload']['psr-4']);
    }
}
