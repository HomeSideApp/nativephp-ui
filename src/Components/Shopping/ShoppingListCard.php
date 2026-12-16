<?php

namespace HomeSide\NativeUi\Components\Shopping;

use HomeSide\NativeUi\Support\Color\CategoryColor;
use HomeSide\NativeUi\Support\Theme\Tokens;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-shopping-list-card — one shopping list summary with progress.
 *
 * Props: listId, title, completed, total, scopeLabel, tint (#RRGGBB, optional),
 *        showProgress (default true; false hides the whole progress block)
 * Events: open-requested (string listId) on press, menu-requested (string listId)
 *         on long press or on the trailing menu button
 */
final class ShoppingListCard extends NativeComponent
{
    public string $listId = '';

    public string $title = '';

    public int $completed = 0;

    public int $total = 0;

    public string $scopeLabel = '';

    public string $tint = '';

    public bool $showProgress = true;

    public function percent(): int
    {
        if ($this->total <= 0) {
            return 0;
        }

        return (int) max(0, min(100, round(($this->completed / $this->total) * 100)));
    }

    public function isEmpty(): bool
    {
        return $this->total <= 0;
    }

    public function isComplete(): bool
    {
        return $this->total > 0 && $this->completed >= $this->total;
    }

    public function requestOpen(): void
    {
        if ($this->listId === '') {
            return;
        }

        $this->emit('open-requested', $this->listId);
    }

    public function requestMenu(): void
    {
        if ($this->listId === '') {
            return;
        }

        $this->emit('menu-requested', $this->listId);
    }

    public function tintDot(): string
    {
        $tokens = Tokens::all();
        $resolved = CategoryColor::resolve($this->tint, $tokens['color']['light']);

        return $resolved['source'] ?? '';
    }

    public function render(): View
    {
        return view('homeside-ui::components.shopping.shopping-list-card', [
            'percent' => $this->percent(),
            'isEmpty' => $this->isEmpty(),
            'isComplete' => $this->isComplete(),
            'tintDot' => $this->tintDot(),
        ]);
    }
}
