<?php

namespace HomeSide\NativeUi\Components\Foundation;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-card — generic surface card.
 *
 * Tag:      <native:hs-card>
 * Props:    title (string, required), subtitle (string), variant (filled|outlined),
 *           disabled (bool), pressable (bool)
 * Events:   pressed (no payload)
 */
final class Card extends NativeComponent
{
    public const VARIANTS = ['filled', 'outlined'];

    public string $title = '';

    public string $subtitle = '';

    public string $variant = 'filled';

    public bool $disabled = false;

    public bool $pressable = true;

    public function variantClass(): string
    {
        return in_array($this->variant, self::VARIANTS, true) ? $this->variant : 'filled';
    }

    public function requestPress(): void
    {
        if ($this->disabled || ! $this->pressable) {
            return;
        }

        $this->emit('pressed');
    }

    public function render(): View
    {
        return view('homeside-ui::components.foundation.card');
    }
}
