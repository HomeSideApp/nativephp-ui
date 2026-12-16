<?php

namespace HomeSide\NativeUi\Components\Feedback;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-error-state — blocking error message with retry action.
 *
 * Props: title, message, retryLabel
 * Events: retry-requested
 */
final class ErrorState extends NativeComponent
{
    public string $title = 'Algo salió mal';

    public string $message = '';

    public string $retryLabel = '';

    public function requestRetry(): void
    {
        if ($this->retryLabel === '') {
            return;
        }

        $this->emit('retry-requested');
    }

    public function render(): View
    {
        return view('homeside-ui::components.feedback.error-state');
    }
}
