<?php

namespace HomeSide\NativeUi\Components\Foundation;

use HomeSide\NativeUi\Support\Icon\IconCatalog;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-badge — compact textual status label (never colour-only).
 *
 * Props: label, tone (neutral|accent|success|warning|info|destructive), icon (optional)
 * Events: none
 */
final class Badge extends NativeComponent
{
    public const TONES = ['neutral', 'accent', 'success', 'warning', 'info', 'destructive'];

    public string $label = '';

    public string $tone = 'neutral';

    public string $icon = '';

    public bool $dot = false;

    public function normalizedTone(): string
    {
        return in_array($this->tone, self::TONES, true) ? $this->tone : 'neutral';
    }

    public function resolvedIcon(): string
    {
        return $this->icon === '' ? '' : IconCatalog::resolve($this->icon);
    }

    public function render(): View
    {
        return view('homeside-ui::components.foundation.badge', [
            'resolvedIconName' => $this->resolvedIcon(),
        ]);
    }
}
