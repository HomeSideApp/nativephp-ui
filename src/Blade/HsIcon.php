<?php

namespace HomeSide\NativeUi\Blade;

use Native\Mobile\Edge\Components\Native\NativeBladeComponent;

/**
 * Blade entry point for <native:hs-icon name="home" size="24" tint="on-surface" />.
 *
 * Self-closing: the element never has children.
 */
final class HsIcon extends NativeBladeComponent
{
    protected bool $isSelfClosing = true;

    protected function elementType(): string
    {
        return 'hs_icon';
    }
}
