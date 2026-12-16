<?php

namespace HomeSide\NativeUi\Components\Shopping;

use HomeSide\NativeUi\Support\Color\Contrast;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-category-header — collapsible shopping category header.
 *
 * Props: categoryId, title, count, expanded, tint (#RRGGBB dot, optional)
 * Events: toggle-requested (string categoryId)
 */
final class CategoryHeader extends NativeComponent
{
    public string $categoryId = '';

    public string $title = '';

    public int $count = 0;

    public bool $expanded = true;

    public string $tint = '';

    public function requestToggle(): void
    {
        if ($this->categoryId === '') {
            return;
        }

        $this->emit('toggle-requested', $this->categoryId);
    }

    public function tintHex(): ?string
    {
        return Contrast::isValidHex($this->tint) ? strtoupper($this->tint) : null;
    }

    public function render(): View
    {
        return view('homeside-ui::components.shopping.category-header', [
            'tintHex' => $this->tintHex(),
            'chevron' => $this->expanded ? 'chevron-down' : 'chevron-right',
        ]);
    }
}
