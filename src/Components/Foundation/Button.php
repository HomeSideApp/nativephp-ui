<?php

namespace HomeSide\NativeUi\Components\Foundation;

use HomeSide\NativeUi\Support\Icon\IconCatalog;
use HomeSide\NativeUi\Support\Icon\IconTint;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-button — primary action button.
 *
 * Props: label, icon (optional hs-icon name), variant (primary|secondary|ghost|destructive|destructive-outline|outline),
 *        size (sm|md), disabled, busy
 * Events: pressed (no payload) — never while disabled or busy.
 */
final class Button extends NativeComponent
{
    public const VARIANTS = ['primary', 'secondary', 'ghost', 'destructive', 'destructive-outline', 'outline'];

    public const SIZES = ['sm', 'md'];

    public string $label = '';

    public string $icon = '';

    public string $variant = 'primary';

    public string $size = 'md';

    public bool $disabled = false;

    public bool $busy = false;

    public function normalizedVariant(): string
    {
        return in_array($this->variant, self::VARIANTS, true) ? $this->variant : 'primary';
    }

    public function normalizedSize(): string
    {
        return in_array($this->size, self::SIZES, true) ? $this->size : 'md';
    }

    public function resolvedIcon(): string
    {
        return $this->icon === '' ? '' : IconCatalog::resolve($this->icon);
    }

    public function iconTint(): string
    {
        return IconTint::resolve(match ($this->normalizedVariant()) {
            'primary' => 'on-primary',
            'destructive' => 'on-destructive',
            'destructive-outline' => 'destructive-text',
            default => 'primary',
        });
    }

    public function requestPress(): void
    {
        if ($this->disabled || $this->busy || $this->label === '') {
            return;
        }

        $this->emit('pressed');
    }

    public function render(): View
    {
        return view('homeside-ui::components.foundation.button', [
            'resolvedIconName' => $this->resolvedIcon(),
            'normalizedVariant' => $this->normalizedVariant(),
            'normalizedSize' => $this->normalizedSize(),
        ]);
    }
}
