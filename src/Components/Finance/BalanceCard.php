<?php

namespace HomeSide\NativeUi\Components\Finance;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-balance-card — balance summary with tone.
 * Props: title, amountLabel, subtitle, tone (positive|zero|negative)
 * Events: detail-requested
 */
final class BalanceCard extends NativeComponent
{
    public string $title = '';

    public string $amountLabel = '';

    public string $subtitle = '';

    public string $tone = 'zero';

    public function requestDetail(): void
    {
        $this->emit('detail-requested');
    }

    public function render(): View
    {
        return view('homeside-ui::components.finance.balance-card', [
            'tone' => in_array($this->tone, ['positive', 'zero', 'negative'], true) ? $this->tone : 'zero',
        ]);
    }
}
