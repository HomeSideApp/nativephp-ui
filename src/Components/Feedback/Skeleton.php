<?php

namespace HomeSide\NativeUi\Components\Feedback;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-skeleton — static placeholder shapes for loading content (design kit,
 * Skeleton y Spinner). The EDGE Tailwind subset has no animate-pulse, so bars
 * are static shapes.
 *
 * Props: variant (circle|line|block), widthClass, lines, height (dp, block)
 */
final class Skeleton extends NativeComponent
{
    public const VARIANTS = ['circle', 'line', 'block'];

    public string $variant = 'line';

    public string $widthClass = '';

    public int $lines = 1;

    public int $height = 56;

    public function normalizedVariant(): string
    {
        return in_array($this->variant, self::VARIANTS, true) ? $this->variant : 'line';
    }

    public function barCount(): int
    {
        return $this->normalizedVariant() === 'line' ? max(1, $this->lines) : 1;
    }

    public function resolvedWidthClass(): string
    {
        if (trim($this->widthClass) !== '') {
            return $this->widthClass;
        }

        return $this->normalizedVariant() === 'circle' ? 'w-10 h-10' : 'w-full';
    }

    public function render(): View
    {
        return view('homeside-ui::components.feedback.skeleton', [
            'shape' => $this->normalizedVariant(),
            'count' => $this->barCount(),
            'width' => $this->resolvedWidthClass(),
        ]);
    }
}
