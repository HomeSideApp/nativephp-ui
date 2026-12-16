<?php

namespace HomeSide\NativeUi\Components\Recipes;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-recipe-step-card — numbered step with photos and timers.
 * Props: stepId, number, title, text, photoSources ([urls]), timers ([{label, seconds}])
 * Events: open-photo-requested (id, index), timer-requested (id, index)
 */
final class RecipeStepCard extends NativeComponent
{
    public string $stepId = '';

    public int $number = 0;

    public string $title = '';

    public string $text = '';

    /** @var array<int, string> */
    public array $photoSources = [];

    /** @var array<int, array{label?: string, seconds?: int}> */
    public array $timers = [];

    public function requestPhoto(int $index): void
    {
        if ($this->stepId === '' || ! isset($this->photoSources[$index])) {
            return;
        }

        $this->emit('open-photo-requested', $this->stepId, $index);
    }

    public function requestTimer(int $index): void
    {
        if ($this->stepId === '' || ! isset($this->timers[$index])) {
            return;
        }

        $this->emit('timer-requested', $this->stepId, $index);
    }

    /** @return list<array{source: string, index: int}> */
    public function photos(): array
    {
        $out = [];

        foreach (array_values($this->photoSources) as $index => $source) {
            if (is_string($source) && $source !== '') {
                $out[] = ['source' => $source, 'index' => $index];
            }
        }

        return $out;
    }

    /** @return list<array{label: string, seconds: int, index: int}> */
    public function normalizedTimers(): array
    {
        $out = [];

        foreach (array_values($this->timers) as $index => $timer) {
            if (is_array($timer)) {
                $out[] = [
                    'label' => (string) ($timer['label'] ?? 'Timer'),
                    'seconds' => max(0, (int) ($timer['seconds'] ?? 0)),
                    'index' => $index,
                ];
            }
        }

        return $out;
    }

    public function render(): View
    {
        return view('homeside-ui::components.recipes.recipe-step-card', [
            'photos' => $this->photos(),
            'normalizedTimers' => $this->normalizedTimers(),
        ]);
    }
}
