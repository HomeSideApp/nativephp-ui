<?php

namespace HomeSide\NativeUi\Components\Foundation;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-separator — thin divider.
 *
 * Props: tone (default|strong), inset (bool)
 * Events: none
 */
final class Separator extends NativeComponent
{
    public string $tone = 'default';

    public bool $inset = false;

    public function render(): View
    {
        return view('homeside-ui::components.foundation.separator');
    }
}
