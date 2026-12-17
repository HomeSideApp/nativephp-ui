<?php

namespace HomeSide\NativeUi\Components\Shopping;

use Illuminate\View\View;

/**
 * hs-product-row — horizontal variant of hs-product-tile (same contract/events).
 */
final class ProductRow extends ProductTile
{
    public function render(): View
    {
        return view('homeside-ui::components.shopping.product-row', [
            'resolvedIconName' => $this->resolvedIcon(),
            'initial' => $this->initial(),
            'tintClass' => $this->tintClasses(),
            'indicator' => $this->stateIndicator(),
        ]);
    }
}
