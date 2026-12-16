<?php

namespace HomeSide\NativeUi\Components\Shopping;

use HomeSide\NativeUi\Support\Color\CategoryColor;
use HomeSide\NativeUi\Support\Icon\IconCatalog;
use HomeSide\NativeUi\Support\Theme\Tokens;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-product-tile — shopping product tile with soft category tint.
 *
 * Props: itemId, title, quantityLabel, icon, imageSource, categoryColor,
 *        checked, pending, failed, disabled
 * Events: toggle-requested (string itemId) on press, edit-requested (string itemId) on long press
 */
class ProductTile extends NativeComponent
{
    public string $itemId = '';

    public string $title = '';

    public string $quantityLabel = '';

    public string $icon = 'shopping-basket';

    public string $imageSource = '';

    public string $categoryColor = '';

    public bool $checked = false;

    public bool $pending = false;

    public bool $failed = false;

    public bool $disabled = false;

    public function resolvedIcon(): string
    {
        return IconCatalog::resolve($this->icon);
    }

    public function requestToggle(): void
    {
        if ($this->disabled || $this->itemId === '') {
            return;
        }

        $this->emit('toggle-requested', $this->itemId);
    }

    public function requestEdit(): void
    {
        if ($this->disabled || $this->itemId === '') {
            return;
        }

        $this->emit('edit-requested', $this->itemId);
    }

    public function tintClasses(): string
    {
        $tokens = Tokens::all();
        $light = CategoryColor::resolve($this->categoryColor, $tokens['color']['light']);
        $dark = CategoryColor::resolve($this->categoryColor, $tokens['color']['dark']);

        $tint = 'border bg-['.$light['tint'].'] dark:bg-['.$dark['tint'].'] border-['.$light['border'].'] dark:border-['.$dark['border'].']';

        if ($this->failed) {
            return $tint.' border-2 border-theme-destructive';
        }

        if ($this->checked) {
            return $tint.' border-2 border-theme-primary';
        }

        return $tint;
    }

    public function stateIndicator(): string
    {
        if ($this->failed) {
            return 'alert-circle';
        }

        if ($this->pending) {
            return 'clock';
        }

        return $this->checked ? 'check' : '';
    }

    public function render(): View
    {
        return view('homeside-ui::components.shopping.product-tile', [
            'resolvedIconName' => $this->resolvedIcon(),
            'tintClass' => $this->tintClasses(),
            'indicator' => $this->stateIndicator(),
        ]);
    }
}
