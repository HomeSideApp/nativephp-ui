<?php

namespace HomeSide\NativeUi\Components\Recipes;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-ingredient-row — checkable ingredient line.
 * Props: itemId, name, quantityLabel, checked, enabled
 * Events: toggle-requested (id)
 */
final class IngredientRow extends NativeComponent
{
    public string $itemId = '';

    public string $name = '';

    public string $quantityLabel = '';

    public bool $checked = false;

    public bool $enabled = true;

    public function handleChange(bool $value): void
    {
        if (! $this->enabled || $this->itemId === '' || $value === $this->checked) {
            return;
        }

        $this->emit('toggle-requested', $this->itemId);
    }

    public function render(): View
    {
        return view('homeside-ui::components.recipes.ingredient-row');
    }
}
