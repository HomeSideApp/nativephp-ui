<?php

declare(strict_types=1);

namespace HomeSide\NativeUi\Support\Theme;

/**
 * Non-destructive, deterministic merge of the package theme defaults into a
 * consumer's config/native-ui.php array.
 *
 * Rules:
 *  - a value already set by the consumer always wins and is never rewritten;
 *  - missing keys from the defaults are added;
 *  - null never overwrites a set value.
 *
 * The result is a proposal: callers decide whether to write it.
 */
final class ThemeMerger
{
    /**
     * @param  array<string, mixed>  $existing
     * @param  array<string, mixed>  $defaults
     * @return array{merged: array<string, mixed>, added: list<string>, kept: list<string>, conflicts: list<string>}
     */
    public static function merge(array $existing, array $defaults): array
    {
        $added = [];
        $kept = [];
        $conflicts = [];

        $merged = self::walk($existing, $defaults, '', $added, $kept, $conflicts);

        sort($added);
        sort($kept);
        sort($conflicts);

        return ['merged' => $merged, 'added' => $added, 'kept' => $kept, 'conflicts' => $conflicts];
    }

    /**
     * @param  array<string, mixed>  $existing
     * @param  array<string, mixed>  $defaults
     * @param  list<string>  $added
     * @param  list<string>  $kept
     * @param  list<string>  $conflicts
     * @return array<string, mixed>
     */
    private static function walk(array $existing, array $defaults, string $prefix, array &$added, array &$kept, array &$conflicts): array
    {
        ksort($defaults);
        $result = $existing;

        foreach ($defaults as $key => $defaultValue) {
            $path = $prefix === '' ? (string) $key : $prefix.'.'.$key;

            if (! array_key_exists($key, $existing) || $existing[$key] === null) {
                $result[$key] = $defaultValue;
                $added[] = $path;

                continue;
            }

            if (is_array($defaultValue) && is_array($existing[$key])) {
                $result[$key] = self::walk($existing[$key], $defaultValue, $path, $added, $kept, $conflicts);

                continue;
            }

            $kept[] = $path;

            if ($existing[$key] !== $defaultValue) {
                $conflicts[] = $path;
            }
        }

        return $result;
    }
}
