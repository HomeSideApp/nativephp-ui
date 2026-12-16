<?php

namespace HomeSide\NativeUi\Components\Forms;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-toggle — boolean switch with label.
 *
 * Props: label, value (bool), disabled
 * Events: value-changed (bool)
 */
final class Toggle extends NativeComponent
{
    public string $label = '';

    public bool $value = false;

    public bool $disabled = false;

    public function handleChange(bool $next): void
    {
        if ($this->disabled || $next === $this->value) {
            return;
        }

        $this->emit('value-changed', $next);
    }

    public function render(): View
    {
        return view('homeside-ui::components.forms.toggle');
    }
}
