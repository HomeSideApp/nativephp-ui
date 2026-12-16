<?php

namespace HomeSide\NativeUi\Components\Feedback;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-confirm-dialog — modal confirmation built on native:modal.
 *
 * Props: visible, title, message, confirmLabel, cancelLabel, destructive
 * Events: confirmed, dismissed
 */
final class ConfirmDialog extends NativeComponent
{
    public bool $visible = false;

    public string $title = '';

    public string $message = '';

    public string $confirmLabel = 'Confirmar';

    public string $cancelLabel = 'Cancelar';

    public bool $destructive = true;

    public function confirm(): void
    {
        if (! $this->visible) {
            return;
        }

        $this->emit('confirmed');
    }

    public function dismiss(): void
    {
        if (! $this->visible) {
            return;
        }

        $this->emit('dismissed');
    }

    public function render(): View
    {
        return view('homeside-ui::components.feedback.confirm-dialog');
    }
}
