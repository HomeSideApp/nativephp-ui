<?php

declare(strict_types=1);

namespace App\NativeComponents;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

final class FoundationScreen extends NativeComponent
{
    public string $lastEvent = 'none';

    public int $pressCount = 0;

    public function goBack(): void
    {
        $this->back();
    }

    public function onButtonPressed(): void
    {
        $this->lastEvent = 'hs-button: pressed';
        $this->pressCount++;
    }

    public function onIconButtonPressed(): void
    {
        $this->lastEvent = 'hs-icon-button: pressed';
        $this->pressCount++;
    }

    public function onHeaderAction(): void
    {
        $this->lastEvent = 'hs-section-header: action-requested';
        $this->pressCount++;
    }

    public function onCardPressed(): void
    {
        $this->lastEvent = 'hs-card: pressed';
        $this->pressCount++;
    }

    public function render(): View
    {
        return view('native.foundation');
    }
}
