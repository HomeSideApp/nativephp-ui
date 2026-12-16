<?php

namespace HomeSide\NativeUi\Components\Foundation;

use HomeSide\NativeUi\Support\Icon\IconCatalog;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-accordion-header — collapsible section header (controlled).
 *
 * EDGE rejects component slots, so the panel is rendered by the consumer
 * (`@if ($expanded) … @endif`) right after this header.
 *
 * Props: title, icon, count, expanded
 * Events: toggle-requested
 */
final class AccordionHeader extends NativeComponent
{
    public string $title = '';

    public string $icon = '';

    public string $count = '';

    public bool $expanded = false;

    public function resolvedIcon(): string
    {
        return $this->icon === '' ? 'chevron-down' : IconCatalog::resolve($this->icon);
    }

    public function requestToggle(): void
    {
        $this->emit('toggle-requested');
    }

    public function render(): View
    {
        return view('homeside-ui::components.foundation.accordion-header', [
            'resolvedIconName' => $this->resolvedIcon(),
            'chevron' => $this->expanded ? 'chevron-down' : 'chevron-right',
        ]);
    }
}
