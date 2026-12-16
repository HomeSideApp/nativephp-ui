<?php

namespace HomeSide\NativeUi\Components\Recipes;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-timer-display — countdown display with start/pause/reset intents.
 * Props: remainingSeconds, running, label
 * Events: start-requested, pause-requested, reset-requested
 */
final class TimerDisplay extends NativeComponent
{
    public int $remainingSeconds = 0;

    public bool $running = false;

    public string $label = '';

    public function format(): string
    {
        $seconds = max(0, $this->remainingSeconds);
        $minutes = intdiv($seconds, 60);
        $rest = $seconds % 60;

        return sprintf('%02d:%02d', $minutes, $rest);
    }

    public function requestStart(): void
    {
        if ($this->running || $this->remainingSeconds <= 0) {
            return;
        }

        $this->emit('start-requested');
    }

    public function requestPause(): void
    {
        if (! $this->running) {
            return;
        }

        $this->emit('pause-requested');
    }

    public function requestReset(): void
    {
        $this->emit('reset-requested');
    }

    public function render(): View
    {
        return view('homeside-ui::components.recipes.timer-display', [
            'formatted' => $this->format(),
        ]);
    }
}
