<?php

namespace HomeSide\NativeUi\Components\Foundation;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-section-header — section title with optional subtitle and action.
 *
 * Props: title, subtitle, actionLabel
 * Events: action-requested (no payload)
 */
final class SectionHeader extends NativeComponent
{
    public string $title = '';

    public string $subtitle = '';

    public string $actionLabel = '';

    public function requestAction(): void
    {
        if ($this->actionLabel === '') {
            return;
        }

        $this->emit('action-requested');
    }

    public function render(): View
    {
        return view('homeside-ui::components.foundation.section-header');
    }
}
