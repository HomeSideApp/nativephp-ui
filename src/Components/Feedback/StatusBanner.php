<?php

namespace HomeSide\NativeUi\Components\Feedback;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-status-banner — inline tone banner with optional action.
 * Props: tone (info|success|warning|error), message, actionLabel
 * Events: action-requested
 */
final class StatusBanner extends NativeComponent
{
    public const TONES = ['info', 'success', 'warning', 'error'];

    public string $tone = 'info';

    public ?string $message = '';

    public string $actionLabel = '';

    public function requestAction(): void
    {
        if ($this->actionLabel === '') {
            return;
        }

        $this->emit('action-requested');
    }

    public function render(): View
    {
        return view('homeside-ui::components.feedback.status-banner', [
            'tone' => in_array($this->tone, self::TONES, true) ? $this->tone : 'info',
        ]);
    }
}
