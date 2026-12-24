<?php

namespace HomeSide\NativeUi\Components\Navigation;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-sheet-header — title row for a bottom sheet / modal.
 * Props: title, description, subtitle, canDismiss
 * Events: dismissed
 */
final class SheetHeader extends NativeComponent
{
    public string $title = '';

    public string $description = '';

    public string $subtitle = '';

    public bool $canDismiss = true;

    public function dismiss(): void
    {
        if (! $this->canDismiss) {
            return;
        }

        $this->emit('dismissed');
    }

    public function render(): View
    {
        return view('homeside-ui::components.navigation.sheet-header');
    }
}
