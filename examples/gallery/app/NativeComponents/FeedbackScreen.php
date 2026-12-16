<?php

declare(strict_types=1);

namespace App\NativeComponents;

use App\Support\ThemeSync;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

final class FeedbackScreen extends NativeComponent
{
    public function mount(): void
    {
        ThemeSync::ensure();
    }

    public string $lastEvent = 'none';

    public int $count = 0;

    public bool $dialogVisible = false;

    public function goBack(): void
    {
        $this->back();
    }

    public function onEmptyAction(): void
    {
        $this->lastEvent = 'hs-empty-state: action-requested';
        $this->count++;
    }

    public function onRetry(): void
    {
        $this->lastEvent = 'hs-error-state: retry-requested';
        $this->count++;
    }

    public function openDialog(): void
    {
        $this->dialogVisible = true;
    }

    public function confirmDialog(): void
    {
        $this->dialogVisible = false;
        $this->lastEvent = 'hs-confirm-dialog: confirmed';
        $this->count++;
    }

    public function dismissDialog(): void
    {
        $this->dialogVisible = false;
        $this->lastEvent = 'hs-confirm-dialog: dismissed';
    }

    public function render(): View
    {
        return view('native.feedback');
    }
}
