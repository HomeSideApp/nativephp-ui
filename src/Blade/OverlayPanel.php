<?php

namespace HomeSide\NativeUi\Blade;

use Native\Mobile\Edge\Components\Native\NativeBladeComponent;

/**
 * Blade container for <native:hs-overlay-panel> … </native:hs-overlay-panel>.
 */
final class OverlayPanel extends NativeBladeComponent
{
    protected bool $isSelfClosing = false;

    protected function elementType(): string
    {
        return 'hs_overlay_panel';
    }
}
