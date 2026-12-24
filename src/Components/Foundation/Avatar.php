<?php

namespace HomeSide\NativeUi\Components\Foundation;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-avatar — circular avatar with image or initials fallback (design kit, Avatar).
 *
 * Props: src, initials, name, size (sm|md|lg), counter, label
 */
final class Avatar extends NativeComponent
{
    public const SIZES = ['sm' => 32, 'md' => 40, 'lg' => 48];

    public string $src = '';

    public string $initials = '';

    public string $name = '';

    public string $size = 'md';

    public string $counter = '';

    public string $label = '';

    public function normalizedSize(): string
    {
        return array_key_exists($this->size, self::SIZES) ? $this->size : 'md';
    }

    public function pixels(): int
    {
        return self::SIZES[$this->normalizedSize()];
    }

    public function sizeClass(): string
    {
        return match ($this->normalizedSize()) {
            'sm' => 'w-8 h-8',
            'lg' => 'w-12 h-12',
            default => 'w-10 h-10',
        };
    }

    public function resolvedInitials(): string
    {
        if (trim($this->initials) !== '') {
            return mb_strtoupper(mb_substr(trim($this->initials), 0, 2));
        }

        $words = preg_split('/\s+/u', trim($this->name)) ?: [];
        $words = array_values(array_filter($words, static fn (string $word): bool => $word !== ''));
        $letters = '';

        foreach (array_slice($words, 0, 2) as $word) {
            $letters .= mb_strtoupper(mb_substr($word, 0, 1));
        }

        return $letters;
    }

    public function fallbackLabel(): string
    {
        if (trim($this->label) !== '') {
            return $this->label;
        }

        return trim($this->name) !== '' ? $this->name : $this->resolvedInitials();
    }

    public function render(): View
    {
        return view('homeside-ui::components.foundation.avatar', [
            'size' => $this->normalizedSize(),
            'dimension' => $this->sizeClass(),
            'fallback' => $this->resolvedInitials(),
            'a11yLabel' => $this->fallbackLabel(),
        ]);
    }
}
