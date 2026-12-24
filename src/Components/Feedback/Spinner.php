<?php

namespace HomeSide\NativeUi\Components\Feedback;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-spinner — activity indicator with label (design kit, Skeleton y Spinner).
 *
 * Props: size (sm|md), label, tone (default|primary)
 */
final class Spinner extends NativeComponent
{
    public string $size = 'md';

    public string $label = 'Cargando';

    public string $tone = 'default';

    public function normalizedSize(): string
    {
        return $this->size === 'sm' ? 'sm' : 'md';
    }

    public function normalizedTone(): string
    {
        return $this->tone === 'primary' ? 'primary' : 'default';
    }

    public function render(): View
    {
        return view('homeside-ui::components.feedback.spinner', [
            'size' => $this->normalizedSize(),
            'tone' => $this->normalizedTone(),
        ]);
    }
}
