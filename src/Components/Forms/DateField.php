<?php

namespace HomeSide\NativeUi\Components\Forms;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-date-field — native date picker field.
 *
 * Props: label, value (YYYY-MM-DD or ''), placeholder, min, max
 * Events: value-changed (string)
 */
final class DateField extends NativeComponent
{
    public string $label = '';

    public string $value = '';

    public string $placeholder = '';

    public string $min = '';

    public string $max = '';

    public function handleChange(?string $value): void
    {
        $next = (string) $value;

        if ($next === $this->value) {
            return;
        }

        $this->emit('value-changed', $next);
    }

    public function render(): View
    {
        return view('homeside-ui::components.forms.date-field');
    }
}
