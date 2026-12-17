<?php

namespace HomeSide\NativeUi\Components\Shopping;

use HomeSide\NativeUi\Support\Color\CategoryColor;
use HomeSide\NativeUi\Support\Icon\IconCatalog;
use HomeSide\NativeUi\Support\Theme\Tokens;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-recent-product-chip — compact product shortcut (recents / catalog).
 *
 * Props: productId, title, imageSource, icon, categoryColor, disabled
 * Events: add-requested (string productId)
 */
final class RecentProductChip extends NativeComponent
{
    public string $productId = '';

    public string $title = '';

    public string $imageSource = '';

    public string $icon = 'shopping-basket';

    public string $categoryColor = '';

    public bool $disabled = false;

    public function resolvedIcon(): string
    {
        // Empty icon means "no icon": the view falls back to the product initial.
        return trim($this->icon) === '' ? '' : IconCatalog::resolve($this->icon);
    }

    public function initial(): string
    {
        $title = trim($this->title);

        return $title === '' ? '?' : mb_strtoupper(mb_substr($title, 0, 1));
    }

    public function requestAdd(): void
    {
        if ($this->disabled || $this->productId === '') {
            return;
        }

        $this->emit('add-requested', $this->productId);
    }

    public function tint(): array
    {
        $tokens = Tokens::all();
        $light = CategoryColor::resolve($this->categoryColor, $tokens['color']['light']);
        $dark = CategoryColor::resolve($this->categoryColor, $tokens['color']['dark']);

        return [
            'light' => $light['tint'],
            'dark' => $dark['tint'],
            'borderLight' => $light['border'],
            'borderDark' => $dark['border'],
        ];
    }

    public function render(): View
    {
        return view('homeside-ui::components.shopping.recent-product-chip', [
            'resolvedIconName' => $this->resolvedIcon(),
            'initial' => $this->initial(),
            'tint' => $this->tint(),
        ]);
    }
}
