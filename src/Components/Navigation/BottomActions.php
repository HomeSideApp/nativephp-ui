<?php

namespace HomeSide\NativeUi\Components\Navigation;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-bottom-actions — sticky primary/secondary action bar.
 * Props: primaryLabel, secondaryLabel, disabled, busy, destructive, bordered
 * Events: primary-requested, secondary-requested
 */
final class BottomActions extends NativeComponent
{
    public string $primaryLabel = '';

    public string $secondaryLabel = '';

    public bool $disabled = false;

    public bool $busy = false;

    public bool $destructive = false;

    public bool $bordered = false;

    public function requestPrimary(): void
    {
        if ($this->disabled || $this->busy || $this->primaryLabel === '') {
            return;
        }

        $this->emit('primary-requested');
    }

    public function requestSecondary(): void
    {
        if ($this->disabled || $this->busy || $this->secondaryLabel === '') {
            return;
        }

        $this->emit('secondary-requested');
    }

    public function render(): View
    {
        return view('homeside-ui::components.navigation.bottom-actions');
    }
}
