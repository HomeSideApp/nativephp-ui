<?php

namespace HomeSide\NativeUi\Blade;

use Native\Mobile\Edge\Components\Native\NativeBladeComponent;

/**
 * Blade container for <native:hs-dialog> … </native:hs-dialog>.
 */
final class Dialog extends NativeBladeComponent
{
    protected bool $isSelfClosing = false;

    protected function elementType(): string
    {
        return 'hs_dialog';
    }
}
