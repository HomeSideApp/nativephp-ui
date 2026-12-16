<?php

namespace HomeSide\NativeUi\Components\Foundation;

use HomeSide\NativeUi\Support\Icon\IconCatalog;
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

    public string $icon = '';

    public bool $selected = false;

    public string $badgeLabel = '';

    public string $badgeTone = 'accent';

    public bool $badgeDot = false;

    public string $body = '';

    public string $footerStart = '';

    public string $footerEnd = '';

    public function resolvedIcon(): string
    {
        return $this->icon === '' ? '' : IconCatalog::resolve($this->icon);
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
        return view('homeside-ui::components.foundation.card', [
            'resolvedIconName' => $this->resolvedIcon(),
        ]);
    }
}
