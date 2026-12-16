<?php

declare(strict_types=1);

namespace App\NativeComponents;

use HomeSide\NativeUi\Support\Theme\Tokens;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * /gallery/tokens — renders the light and dark palettes, radii, spacing and
 * typography directly from design/tokens.json so the tokens can be checked
 * against the device without any network dependency.
 */
final class TokensScreen extends NativeComponent
{
    public function goBack(): void
    {
        $this->back();
    }

    public function render(): View
    {
        $tokens = Tokens::all();

        return view('native.tokens', [
            'light' => $tokens['color']['light'],
            'dark' => $tokens['color']['dark'],
            'radius' => $tokens['radius'],
            'spacing' => $tokens['spacing'],
            'typography' => $tokens['typography'],
        ]);
    }
}
