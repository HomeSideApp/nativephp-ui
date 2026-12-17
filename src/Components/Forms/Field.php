<?php

namespace HomeSide\NativeUi\Components\Forms;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-field — labelled text input.
 *
 * Props: label, value, placeholder, error, disabled, keyboard (text|email|numeric|decimal|phone)
 * Events: value-changed(string), submitted(string)
 */
final class Field extends NativeComponent
{
    public const KEYBOARDS = ['text', 'email', 'numeric', 'decimal', 'phone'];

    public string $label = '';

    public string $value = '';

    public string $placeholder = '';

    public string $error = '';

    public bool $disabled = false;

    public string $keyboard = 'text';

    public string $prefix = '';

    public string $suffix = '';

    public bool $multiline = false;

    public int $minLines = 0;

    public int $maxLines = 0;

    public function handleChange(string $value): void
    {
        if ($this->disabled) {
            return;
        }

        $this->emit('value-changed', $value);
    }

    public function handleSubmit(string $value = ''): void
    {
        if ($this->disabled) {
            return;
        }

        $this->emit('submitted', $value !== '' ? $value : $this->value);
    }

    public function render(): View
    {
        return view('homeside-ui::components.forms.field');
    }
}
