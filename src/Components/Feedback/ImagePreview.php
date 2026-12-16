<?php

namespace HomeSide\NativeUi\Components\Feedback;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-image-preview — image (or placeholder) with optional remove action.
 * Props: source, alt, canRemove
 * Events: remove-requested, dismissed
 */
final class ImagePreview extends NativeComponent
{
    public string $source = '';

    public string $alt = '';

    public bool $canRemove = false;

    public function requestRemove(): void
    {
        if (! $this->canRemove) {
            return;
        }

        $this->emit('remove-requested');
    }

    public function dismiss(): void
    {
        $this->emit('dismissed');
    }

    public function render(): View
    {
        return view('homeside-ui::components.feedback.image-preview');
    }
}
