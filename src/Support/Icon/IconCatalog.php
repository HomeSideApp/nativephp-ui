<?php

declare(strict_types=1);

namespace HomeSide\NativeUi\Support\Icon;

use RuntimeException;

/**
 * Closed Lucide catalog for the hs-icon element.
 *
 * Source: design/icon-map.json (lucide-static 1.92.0, ISC). Unknown names
 * always resolve to the documented fallback glyph; no user input ever reaches
 * the renderer as raw SVG or XML.
 */
final class IconCatalog
{
    public const MIN_SIZE = 12;

    public const MAX_SIZE = 64;

    public const DEFAULT_SIZE = 24;

    /** @var array<string, mixed>|null */
    private static ?array $catalog = null;

    /** @return array<string, mixed> */
    public static function catalog(?string $path = null): array
    {
        if ($path !== null) {
            return self::read($path);
        }

        return self::$catalog ??= self::read(self::path());
    }

    public static function path(): string
    {
        return dirname(__DIR__, 3).'/design/icon-map.json';
    }

    /** @return array<string, mixed> */
    private static function read(string $path): array
    {
        $raw = @file_get_contents($path);

        if ($raw === false) {
            throw new RuntimeException("Icon catalog not found: {$path}");
        }

        $catalog = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);

        if (! is_array($catalog) || ! isset($catalog['icons']) || ! is_array($catalog['icons'])) {
            throw new RuntimeException("Icon catalog is malformed: {$path}");
        }

        return $catalog;
    }

    public static function flush(): void
    {
        self::$catalog = null;
    }

    public static function fallback(): string
    {
        return (string) (self::catalog()['meta']['fallback'] ?? 'alert-circle');
    }

    /** @return list<string> */
    public static function names(): array
    {
        $names = array_keys(self::catalog()['icons']);
        sort($names);

        return $names;
    }

    public static function has(mixed $name): bool
    {
        return is_string($name)
            && $name !== ''
            && array_key_exists($name, self::catalog()['icons']);
    }

    public static function resolve(mixed $name): string
    {
        return self::has($name) ? (string) $name : self::fallback();
    }

    /** @return list<string> */
    public static function paths(mixed $name): array
    {
        $resolved = self::resolve($name);
        $paths = self::catalog()['icons'][$resolved]['paths'] ?? [];

        return is_array($paths) ? array_values(array_map('strval', $paths)) : [];
    }

    public static function clampSize(mixed $size): int
    {
        if (! is_numeric($size)) {
            return self::DEFAULT_SIZE;
        }

        return max(self::MIN_SIZE, min(self::MAX_SIZE, (int) round((float) $size)));
    }
}
