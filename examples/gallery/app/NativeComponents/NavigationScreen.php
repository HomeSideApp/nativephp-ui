<?php

declare(strict_types=1);

namespace App\NativeComponents;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

final class NavigationScreen extends NativeComponent
{
    public string $lastEvent = 'none';

    public string $tab = 'lists';

    public function goBack(): void
    {
        $this->back();
    }

    public function onTabChanged(string $id): void
    {
        $this->tab = $id;
        $this->lastEvent = 'hs-segmented-tabs: value-changed='.$id;
    }

    public function render(): View
    {
        return view('native.navigation', [
            'tabs' => [
                ['id' => 'lists', 'label' => 'Lists'],
                ['id' => 'recipes', 'label' => 'Recipes'],
                ['id' => 'expenses', 'label' => 'Expenses'],
            ],
        ]);
    }
}
