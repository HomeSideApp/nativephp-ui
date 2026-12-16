<?php

declare(strict_types=1);

namespace App\NativeComponents;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * Gallery index (UI-002 bootstrap).
 *
 * Shows the first Level A component with its states and proves the event
 * contract: every press on an enabled hs-card updates exactly one state
 * counter, so a double binding would show up as pressCount > 1.
 */
final class Gallery extends NativeComponent
{
    public string $lastEvent = 'none';

    public int $pressCount = 0;

    public function onCardPressed(): void
    {
        $this->lastEvent = 'hs-card: pressed';
        $this->pressCount++;
    }

    public function openTokens(): void
    {
        $this->navigate('/gallery/tokens');
    }

    public function openIcons(): void
    {
        $this->navigate('/gallery/icons');
    }

    public function render(): View
    {
        return view('native.gallery');
    }
}
