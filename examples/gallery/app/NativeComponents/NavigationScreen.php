<?php

declare(strict_types=1);

namespace App\NativeComponents;

use App\Support\ThemeSync;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

final class NavigationScreen extends NativeComponent
{
    public function mount(): void
    {
        ThemeSync::ensure();
    }

    public string $lastEvent = 'none';

    public string $tab = 'lists';

    public string $wizardStep = 'ingredients';

    public int $wizardIndex = 1;

    public function goBack(): void
    {
        $this->back();
    }

    public function onTabChanged(string $id): void
    {
        $this->tab = $id;
        $this->lastEvent = 'hs-segmented-tabs: value-changed='.$id;
    }

    public function onStepRequested(string $id): void
    {
        $ids = array_column($this->wizardSteps(), 'id');
        $index = array_search($id, $ids, true);

        if ($index === false) {
            return;
        }

        $this->wizardStep = $id;
        $this->wizardIndex = (int) $index;
        $this->lastEvent = 'hs-wizard-stepper: step-requested='.$id;
    }

    /** @return list<array{id: string, label: string}> */
    private function wizardSteps(): array
    {
        return [
            ['id' => 'general', 'label' => '1. Datos'],
            ['id' => 'ingredients', 'label' => '2. Ingr.'],
            ['id' => 'utensils', 'label' => '3. Útiles'],
            ['id' => 'steps', 'label' => '4. Pasos'],
            ['id' => 'review', 'label' => '5. Rev.'],
        ];
    }

    public function render(): View
    {
        return view('native.navigation', [
            'tabs' => [
                ['id' => 'lists', 'label' => 'Lists', 'icon' => 'layout-grid'],
                ['id' => 'recipes', 'label' => 'Recipes', 'icon' => 'list'],
                ['id' => 'expenses', 'label' => 'Expenses', 'icon' => 'wallet'],
            ],
            'wizardSteps' => $this->wizardSteps(),
        ]);
    }
}
