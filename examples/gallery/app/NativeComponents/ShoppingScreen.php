<?php

declare(strict_types=1);

namespace App\NativeComponents;

use App\Support\ThemeSync;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * /gallery/shopping — recipe media card, active card, food tiles/rows and the
 * household dropdown, all with controlled state.
 */
final class ShoppingScreen extends NativeComponent
{
    public function mount(): void
    {
        ThemeSync::ensure();
    }

    /** @var array<string, array{checked: bool, pending: bool, failed: bool}> */
    public array $items = [
        'huevos' => ['checked' => false, 'pending' => false, 'failed' => false],
        'zanahorias' => ['checked' => true, 'pending' => false, 'failed' => false],
        'pan' => ['checked' => false, 'pending' => true, 'failed' => false],
        'leche' => ['checked' => false, 'pending' => false, 'failed' => true],
    ];

    public string $lastEvent = 'none';

    public string $household = 'casa';

    public bool $householdOpen = false;

    public function goBack(): void
    {
        $this->back();
    }

    public function toggleHousehold(): void
    {
        $this->householdOpen = ! $this->householdOpen;
    }

    public function selectHousehold(string $id): void
    {
        $this->household = $id;
        $this->householdOpen = false;
        $this->lastEvent = 'hs-dropdown: select-requested='.$id;
    }

    public function createHousehold(): void
    {
        $this->householdOpen = false;
        $this->lastEvent = 'hs-dropdown: action-requested';
    }

    public function toggleItem(string $id): void
    {
        if (! isset($this->items[$id])) {
            return;
        }

        $this->items[$id]['checked'] = ! $this->items[$id]['checked'];
        $this->items[$id]['pending'] = false;
        $this->lastEvent = 'hs-product-tile: toggle-requested='.$id;
    }

    public function editItem(string $id): void
    {
        if (! isset($this->items[$id])) {
            return;
        }

        $this->lastEvent = 'hs-product-tile: edit-requested='.$id;
    }

    public function openRecipe(string $id): void
    {
        $this->lastEvent = 'hs-recipe-card: open-requested='.$id;
    }

    public function pressCard(): void
    {
        $this->lastEvent = 'hs-card: pressed';
    }

    public function render(): View
    {
        return view('native.shopping', [
            'recipeImage' => public_path('images/recipe-placeholder.png'),
        ]);
    }
}
