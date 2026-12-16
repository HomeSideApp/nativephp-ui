<?php

declare(strict_types=1);

namespace App\NativeComponents;

use HomeSide\NativeUi\Support\Icon\IconCatalog;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * /gallery/icons — every catalog icon plus the invalid-name fallback.
 * No events: icons are decorative unless labelled.
 */
final class IconsScreen extends NativeComponent
{
    public function goBack(): void
    {
        $this->back();
    }

    public function render(): View
    {
        return view('native.icons', [
            'names' => IconCatalog::names(),
            'sizes' => [16, 20, 24, 32],
        ]);
    }
}
