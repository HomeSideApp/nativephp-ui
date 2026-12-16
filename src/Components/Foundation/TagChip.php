<?php

namespace HomeSide\NativeUi\Components\Foundation;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-tag-chip — selectable/removable filter chip.
 * Props: chipId, label, selected, removable
 * Events: pressed (id), remove-requested (id)
 */
final class TagChip extends NativeComponent
{
    public string $chipId = '';

    public string $label = '';

    public bool $selected = false;

    public bool $removable = false;

    public function press(): void
    {
        if ($this->chipId === '') {
            return;
        }

        $this->emit('pressed', $this->chipId);
    }

    public function remove(): void
    {
        if ($this->chipId === '' || ! $this->removable) {
            return;
        }

        $this->emit('remove-requested', $this->chipId);
    }

    public function render(): View
    {
        return view('homeside-ui::components.foundation.tag-chip');
    }
}
