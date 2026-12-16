<?php

namespace HomeSide\NativeUi\Components\Forms;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-stepper — clamped numeric stepper (quantities, servings).
 *
 * Props: value, min, max, step, disabled, label
 * Events: value-changed (int)
 */
final class Stepper extends NativeComponent
{
    public int $value = 0;

    public int $min = 0;

    public int $max = 99;

    public int $step = 1;

    public bool $disabled = false;

    public string $label = '';

    public function decrement(): void
    {
        $this->applyDelta(-$this->safeStep());
    }

    public function increment(): void
    {
        $this->applyDelta($this->safeStep());
    }

    public function canDecrement(): bool
    {
        return ! $this->disabled && $this->value > $this->min;
    }

    public function canIncrement(): bool
    {
        return ! $this->disabled && $this->value < $this->max;
    }

    private function applyDelta(int $delta): void
    {
        if ($this->disabled || $delta === 0) {
            return;
        }

        $next = max($this->min, min($this->max, $this->value + $delta));

        if ($next === $this->value) {
            return;
        }

        $this->emit('value-changed', $next);
    }

    private function safeStep(): int
    {
        return max(1, abs($this->step));
    }

    public function render(): View
    {
        return view('homeside-ui::components.forms.stepper');
    }
}
