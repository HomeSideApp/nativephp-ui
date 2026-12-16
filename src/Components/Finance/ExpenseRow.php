<?php

namespace HomeSide\NativeUi\Components\Finance;

use HomeSide\NativeUi\Support\Icon\IconCatalog;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-expense-row — movement row (expense or income).
 * Props: expenseId, title, amountLabel, dateLabel, categoryLabel, icon, tone (expense|income|neutral), pending
 * Events: open-requested (id)
 */
final class ExpenseRow extends NativeComponent
{
    public string $expenseId = '';

    public string $title = '';

    public string $amountLabel = '';

    public string $dateLabel = '';

    public string $categoryLabel = '';

    public string $icon = 'receipt';

    public string $tone = 'expense';

    public bool $pending = false;

    public function requestOpen(): void
    {
        if ($this->expenseId === '') {
            return;
        }

        $this->emit('open-requested', $this->expenseId);
    }

    public function render(): View
    {
        $meta = array_filter([$this->categoryLabel, $this->dateLabel], fn (string $v): bool => $v !== '');

        return view('homeside-ui::components.finance.expense-row', [
            'iconName' => IconCatalog::resolve($this->icon),
            'meta' => implode(' · ', $meta),
            'tone' => in_array($this->tone, ['expense', 'income', 'neutral'], true) ? $this->tone : 'expense',
        ]);
    }
}
