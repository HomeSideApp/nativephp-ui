<?php

namespace HomeSide\NativeUi\Components\Feedback;

use HomeSide\NativeUi\Support\Icon\IconCatalog;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-empty-state — zero-data placeholder with optional action.
 *
 * Props: title, body, icon, actionLabel
 * Events: action-requested
 */
final class EmptyState extends NativeComponent
{
    public string $title = '';

    public string $body = '';

    public string $icon = 'list';

    public string $actionLabel = '';

    public function resolvedIcon(): string
    {
        return IconCatalog::resolve($this->icon);
    }

    public function requestAction(): void
    {
        if ($this->actionLabel === '') {
            return;
        }

        $this->emit('action-requested');
    }

    public function render(): View
    {
        return view('homeside-ui::components.feedback.empty-state', [
            'resolvedIconName' => $this->resolvedIcon(),
        ]);
    }
}
