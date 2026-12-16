<?php

namespace HomeSide\NativeUi\Components\Foundation;

use HomeSide\NativeUi\Support\Icon\IconCatalog;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-icon-button — icon-only button; `label` is mandatory for accessibility.
 *
 * Props: icon, label, size (sm|md), disabled
 * Events: pressed (no payload)
 */
final class IconButton extends NativeComponent
{
    public string $icon = 'alert-circle';

    public string $label = '';

    public string $size = 'md';

    public bool $disabled = false;

    public string $variant = 'ghost';

    public string $shape = 'rounded';

    public function resolvedIcon(): string
    {
        return IconCatalog::resolve($this->icon);
    }

    public function requestPress(): void
    {
        if ($this->disabled || $this->label === '') {
            return;
        }

        $this->emit('pressed');
    }

    public function render(): View
    {
        return view('homeside-ui::components.foundation.icon-button', [
            'resolvedIconName' => $this->resolvedIcon(),
            'pixelSize' => $this->size === 'sm' ? 20 : 24,
            'normalizedVariant' => in_array($this->variant, ['ghost', 'outline', 'primary'], true) ? $this->variant : 'ghost',
            'normalizedShape' => $this->shape === 'circle' ? 'circle' : 'rounded',
        ]);
    }
}
