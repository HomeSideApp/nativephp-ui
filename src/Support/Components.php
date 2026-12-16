<?php

namespace HomeSide\NativeUi\Support;

use HomeSide\NativeUi\Components\Foundation\Card;

/**
 * Canonical list of registered EDGE composite (Level A) components.
 *
 * The service provider registers exactly this map; a static test keeps the
 * list, the component classes and the documented catalog in sync.
 */
final class Components
{
    /** @return array<string, class-string> */
    public static function map(): array
    {
        return [
            'hs-card' => Card::class,
        ];
    }
}
