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
        // Empty icon means "no icon": the view falls back to the product initial.
        return trim($this->icon) === '' ? '' : IconCatalog::resolve($this->icon);
    }

    public function initial(): string
    {
        $title = trim($this->title);

        return $title === '' ? '?' : mb_strtoupper(mb_substr($title, 0, 1));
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

    /**
     * Surface/outline values for a palette mode. Reads the consumer theme in
     * config (kept in sync by Theme::merge, so the gallery's forced
     * light/dark toggle swaps both slots), falling back to tokens.json.
     *
     * @return array<string, string>
     */
    private function modeTheme(string $mode): array
    {
        $configTheme = function_exists('app') && app()->bound('config')
            ? config('native-ui.theme.'.$mode)
            : null;

        if (is_array($configTheme) && $configTheme !== []) {
            return array_map('strval', $configTheme);
        }

        return Tokens::all()['color'][$mode];
    }

    public function tintClasses(): string
    {
        $light = CategoryColor::resolve($this->categoryColor, $this->modeTheme('light'));
        $dark = CategoryColor::resolve($this->categoryColor, $this->modeTheme('dark'));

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
            'initial' => $this->initial(),
            'tintClass' => $this->tintClasses(),
            'indicator' => $this->stateIndicator(),
        ]);
    }
}
