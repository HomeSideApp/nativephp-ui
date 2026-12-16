<?php

namespace HomeSide\NativeUi\Components\Navigation;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-wizard-stepper — multi-step progress pills.
 *
 * Props: steps ([{id, label}]), currentStep (0-based index), allowJump
 * Events: step-requested (string id)
 */
final class WizardStepper extends NativeComponent
{
    /** @var array<int, array{id?: string, label?: string}> */
    public array $steps = [];

    public int $currentStep = 0;

    public bool $allowJump = false;

    /**
     * @return list<array{id: string, label: string}>
     */
    public function normalizedSteps(): array
    {
        $out = [];

        foreach ($this->steps as $step) {
            if (is_array($step) && isset($step['id'], $step['label'])) {
                $out[] = ['id' => (string) $step['id'], 'label' => (string) $step['label']];
            }
        }

        return $out;
    }

    public function select(int $index): void
    {
        $steps = $this->normalizedSteps();

        if (! $this->allowJump || ! isset($steps[$index]) || $index === $this->currentStep) {
            return;
        }

        $this->emit('step-requested', $steps[$index]['id']);
    }

    public function render(): View
    {
        return view('homeside-ui::components.navigation.wizard-stepper', [
            'normalized' => $this->normalizedSteps(),
        ]);
    }
}
