<?php

declare(strict_types=1);

namespace HomeSide\NativeUi\Tests\Unit;

use HomeSide\NativeUi\Support\Components;
use HomeSide\NativeUi\Support\Icon\IconCatalog;
use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * Keeps the registered catalogue, its docs and the icon allowlist in sync.
 */
final class ComponentContractTest extends TestCase
{
    private function root(): string
    {
        return dirname(__DIR__, 2);
    }

    public function test_every_registered_component_has_a_doc_page(): void
    {
        $missing = [];

        foreach (array_keys(Components::map()) as $tag) {
            if (! is_file($this->root().'/docs/components/'.$tag.'.md')) {
                $missing[] = $tag;
            }
        }

        self::assertSame([], $missing);
    }

    public function test_component_views_only_use_allowlisted_icon_names(): void
    {
        $dir = $this->root().'/resources/views/components';
        $violations = [];

        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));

        foreach ($iterator as $file) {
            if (! $file->isFile() || $file->getExtension() !== 'php') {
                continue;
            }

            $contents = (string) file_get_contents($file->getPathname());

            preg_match_all('/<native:hs-icon\b[^>]*>/s', $contents, $tags);

            foreach ($tags[0] as $tag) {
                if (! preg_match('/\bname="([^"]*)"/', $tag, $attr)) {
                    continue;
                }

                $value = $attr[1];
                $names = [];

                if (preg_match('/^[a-z0-9-]+$/', $value) === 1) {
                    $names[] = $value;
                } else {
                    // Quoted literals inside the expression, ignoring array keys
                    // such as $icon['name'].
                    preg_match_all("/(?<!\[)'([a-z0-9-]+)'/", $value, $literals);
                    $names = $literals[1];
                }

                foreach ($names as $name) {
                    if (! IconCatalog::has($name)) {
                        $violations[] = $file->getFilename().': '.$name;
                    }
                }
            }
        }

        self::assertSame([], $violations);
    }

    public function test_docs_do_not_advertise_the_removed_zero_count_state(): void
    {
        $doc = (string) file_get_contents($this->root().'/docs/components/hs-category-header.md');

        self::assertStringContainsString('`count <= 0` hides the counter', $doc);

        $shopping = (string) file_get_contents($this->root().'/docs/components/hs-shopping-list-card.md');

        self::assertStringContainsString('show-progress', $shopping);
        self::assertStringContainsString('"Lista vacía"', $shopping);
    }
}
