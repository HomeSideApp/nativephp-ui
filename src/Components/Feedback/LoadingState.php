<?php

namespace HomeSide\NativeUi\Components\Feedback;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-loading-state — spinner or skeleton placeholder with a textual label.
 *
 * Props: label, variant (spinner|skeleton)
 * Events: none
 */
final class LoadingState extends NativeComponent
{
    public string $label = 'Loading…';

    public string $variant = 'spinner';

    public function render(): View
    {
        return view('homeside-ui::components.feedback.loading-state');
    }
}
