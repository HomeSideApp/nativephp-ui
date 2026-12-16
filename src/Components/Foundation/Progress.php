<?php

namespace HomeSide\NativeUi\Components\Foundation;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-progress — determinate progress bar with safe maths.
 *
 * Props: current (int), total (int), label (string)
 * Events: none. total <= 0 yields fraction 0; out-of-range current is clamped.
 */
final class Progress extends NativeComponent
{
    public int $current = 0;

    public int $total = 0;

    public string $label = '';

    public function fraction(): float
    {
        if ($this->total <= 0) {
            return 0.0;
        }

        return max(0.0, min(1.0, $this->current / $this->total));
    }

    public function render(): View
    {
        return view('homeside-ui::components.foundation.progress', [
            'fraction' => $this->fraction(),
        ]);
    }
}
