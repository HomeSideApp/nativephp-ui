<?php

namespace HomeSide\NativeUi\Components\Feedback;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-toast — transient status card (success / deleted / warning / error / info).
 *
 * Props: tone, title, description, actionLabel, dismissible
 * Events: action-requested (only with actionLabel), dismissed (only when dismissible)
 */
final class Toast extends NativeComponent
{
    public const TONES = ['success', 'deleted', 'warning', 'error', 'info'];

    public string $tone = 'info';

    public string $title = '';

    public string $description = '';

    public string $actionLabel = '';

    public bool $dismissible = true;

    public function normalizedTone(): string
    {
        return in_array($this->tone, self::TONES, true) ? $this->tone : 'info';
    }

    public function requestAction(): void
    {
        if ($this->actionLabel === '') {
            return;
        }

        $this->emit('action-requested');
    }

    public function requestDismiss(): void
    {
        if (! $this->dismissible) {
            return;
        }

        $this->emit('dismissed');
    }

    public function render(): View
    {
        return view('homeside-ui::components.feedback.toast', [
            'normalizedTone' => $this->normalizedTone(),
        ]);
    }
}
