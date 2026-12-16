<?php

declare(strict_types=1);

namespace App\NativeComponents;

use App\Support\ThemeMode;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;
use Native\Mobile\UI\Theme;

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

    public string $themeMode = ThemeMode::SYSTEM;

    public function mount(): void
    {
        // Re-push the effective theme to the native token store in a live
        // request. The boot-time push can happen before the bridge is ready
        // on some devices, leaving mobile-ui elements (progress bar, toggle,
        // checkbox, date picker, inputs) on its fallback palette.
        if (class_exists(Theme::class)) {
            Theme::merge([]);
        }
    }

    public function cycleTheme(): void
    {
        $this->themeMode = ThemeMode::next($this->themeMode);
        ThemeMode::apply($this->themeMode);
    }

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

    public function openFoundation(): void
    {
        $this->navigate('/gallery/foundation');
    }

    public function openForms(): void
    {
        $this->navigate('/gallery/forms');
    }

    public function openFeedback(): void
    {
        $this->navigate('/gallery/feedback');
    }

    public function openNavigation(): void
    {
        $this->navigate('/gallery/navigation');
    }

    public function openAlerts(): void
    {
        $this->navigate('/gallery/alerts');
    }

    public function openShopping(): void
    {
        $this->navigate('/gallery/shopping');
    }

    public function render(): View
    {
        return view('native.gallery');
    }
}
