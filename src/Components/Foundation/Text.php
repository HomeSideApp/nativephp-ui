<?php

namespace HomeSide\NativeUi\Components\Foundation;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-text — typography scale entry point.
 *
 * Props: text, variant (display|headline|title|body|label|caption|code),
 *        tone (on-surface|on-surface-variant|on-background|primary|destructive-text),
 *        maxLines (0 = unbounded)
 */
final class Text extends NativeComponent
{
    public const VARIANTS = ['display', 'headline', 'title', 'body', 'label', 'caption', 'code'];

    public const TONES = ['on-surface', 'on-surface-variant', 'on-background', 'primary', 'destructive-text'];

    public string $text = '';

    public string $variant = 'body';

    public string $tone = 'on-surface';

    public int $maxLines = 0;

    public function render(): View
    {
        return view('homeside-ui::components.foundation.text');
    }
}
