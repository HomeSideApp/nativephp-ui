<?php

declare(strict_types=1);

namespace HomeSide\NativeUi\Support\Theme;

use RuntimeException;

/**
 * Read access to design/tokens.json, the single source of truth for the
 * HomeSide visual system.
 */
final class Tokens
{
    /** @var array<string, mixed>|null */
    private static ?array $cache = null;

    public static function path(?string $root = null): string
    {
        return ($root ?? dirname(__DIR__, 3)).'/design/tokens.json';
    }

    /** @return array<string, mixed> */
    public static function load(?string $path = null): array
    {
        $path ??= self::path();
        $raw = @file_get_contents($path);

        if ($raw === false) {
            throw new RuntimeException("Token file not found: {$path}");
        }

        $tokens = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);

        if (! is_array($tokens)) {
            throw new RuntimeException("Token file is not an object: {$path}");
        }

        return $tokens;
    }

    /** @return array<string, mixed> */
    public static function all(): array
    {
        return self::$cache ??= self::load();
    }

    public static function flush(): void
    {
        self::$cache = null;
    }
}
