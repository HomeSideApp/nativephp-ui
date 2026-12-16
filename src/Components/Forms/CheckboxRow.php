<?php

namespace HomeSide\NativeUi\Components\Forms;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-checkbox-row — boolean row with a stable domain id.
 *
 * Props: itemId, label, checked, disabled, subtitle
 * Events: toggle-requested (string id)
 */
final class CheckboxRow extends NativeComponent
{
    public string $itemId = '';

    public string $label = '';

    public bool $checked = false;

    public bool $disabled = false;

    public string $subtitle = '';

    public function handleChange(bool $value): void
    {
        if ($this->disabled || $this->itemId === '' || $value === $this->checked) {
            return;
        }

        $this->emit('toggle-requested', $this->itemId);
    }

    public function render(): View
    {
        return view('homeside-ui::components.forms.checkbox-row');
    }
}
