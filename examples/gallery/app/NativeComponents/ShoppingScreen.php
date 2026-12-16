<?php

declare(strict_types=1);

namespace App\NativeComponents;

use App\Support\ThemeSync;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * /gallery/shopping — UI-006: shopping lists, collapsible categories, product
 * tiles (grid) and rows (list) with stable keys, plus recipe cards.
 */
final class ShoppingScreen extends NativeComponent
{
    /** @var array<int, array{id: string, title: string, completed: int, total: int, scope: string, tint: string}> */
    public array $lists = [
        ['id' => 'compra', 'title' => 'Compra semanal', 'completed' => 2, 'total' => 4, 'scope' => 'Hogar', 'tint' => '#42A5F5'],
        ['id' => 'fiesta', 'title' => 'Cena del sábado', 'completed' => 1, 'total' => 1, 'scope' => 'Personal', 'tint' => '#26A69A'],
        ['id' => 'vacia', 'title' => 'Lista nueva', 'completed' => 0, 'total' => 0, 'scope' => 'Hogar', 'tint' => ''],
    ];

    /** @var array<string, array{id: string, title: string, tint: string, expanded: bool}> */
    public array $categories = [
        'lacteos' => ['id' => 'lacteos', 'title' => 'Lácteos', 'tint' => '#42A5F5', 'expanded' => true],
        'verduras' => ['id' => 'verduras', 'title' => 'Verduras', 'tint' => '#26A69A', 'expanded' => true],
        'panaderia' => ['id' => 'panaderia', 'title' => 'Panadería', 'tint' => '#FFA726', 'expanded' => false],
    ];

    /** @var array<string, array{id: string, title: string, qty: string, icon: string, color: string, category: string, checked: bool, pending: bool, failed: bool, disabled: bool}> */
    public array $items = [
        'huevos' => ['id' => 'huevos', 'title' => 'Huevos', 'qty' => '6 ud', 'icon' => 'egg', 'color' => '#42A5F5', 'category' => 'lacteos', 'checked' => false, 'pending' => false, 'failed' => false, 'disabled' => false],
        'leche' => ['id' => 'leche', 'title' => 'Leche', 'qty' => '2 L', 'icon' => 'milk', 'color' => '#42A5F5', 'category' => 'lacteos', 'checked' => false, 'pending' => false, 'failed' => true, 'disabled' => false],
        'zanahorias' => ['id' => 'zanahorias', 'title' => 'Zanahorias', 'qty' => '500 g', 'icon' => 'carrot', 'color' => '#26A69A', 'category' => 'verduras', 'checked' => true, 'pending' => false, 'failed' => false, 'disabled' => false],
        'pan' => ['id' => 'pan', 'title' => 'Pan', 'qty' => '1 barra', 'icon' => 'croissant', 'color' => '#FFA726', 'category' => 'panaderia', 'checked' => false, 'pending' => true, 'failed' => false, 'disabled' => false],
        'manzanas' => ['id' => 'manzanas', 'title' => 'Manzanas', 'qty' => '1 kg', 'icon' => 'apple', 'color' => 'not-a-hex', 'category' => 'verduras', 'checked' => false, 'pending' => false, 'failed' => false, 'disabled' => true],
    ];

    public string $lastEvent = 'none';

    public string $household = 'casa';

    public bool $householdOpen = false;

    public function mount(): void
    {
        ThemeSync::ensure();
    }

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

    public function openList(string $id): void
    {
        $this->lastEvent = 'hs-shopping-list-card: open-requested='.$id;
    }

    public function menuList(string $id): void
    {
        $this->lastEvent = 'hs-shopping-list-card: menu-requested='.$id;
    }

    public function toggleCategory(string $id): void
    {
        if (! isset($this->categories[$id])) {
            return;
        }

        $this->categories[$id]['expanded'] = ! $this->categories[$id]['expanded'];
        $this->lastEvent = 'hs-category-header: toggle-requested='.$id;
    }

    public function toggleItem(string $id): void
    {
        if (! isset($this->items[$id]) || $this->items[$id]['disabled']) {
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

    /** Moves the last item to the front to prove stable keys survive reordering. */
    public function removeItem(string $id): void
    {
        unset($this->items[$id]);
    }

    public function insertItem(string $id, string $title, string $qty, string $category): void
    {
        $this->items[$id] = [
            'id' => $id,
            'title' => $title,
            'qty' => $qty,
            'icon' => 'milk',
            'color' => '#42A5F5',
            'category' => $category,
            'checked' => false,
            'pending' => false,
            'failed' => false,
            'disabled' => false,
        ];
    }

    public function openRecipe(string $id): void
    {
        $this->lastEvent = 'hs-recipe-card: open-requested='.$id;
    }

    public function pressCard(): void
    {
        $this->lastEvent = 'hs-card: pressed';
    }

    public function moveLastToFirst(): void
    {
        $last = array_key_last($this->items);
        $lastItem = $this->items[$last];
        unset($this->items[$last]);
        $this->items = [$last => $lastItem] + $this->items;
    }

    /** @return list<array<string, mixed>> */
    public function categoryItems(string $category): array
    {
        return array_values(array_filter(
            $this->items,
            fn (array $item): bool => $item['category'] === $category
        ));
    }

    public function render(): View
    {
        $grouped = [];
        $rows = [];

        foreach ($this->categories as $id => $category) {
            $chunks = array_chunk($this->categoryItems($id), 3);
            $grouped[$id] = [
                'category' => $category,
                'count' => count($this->categoryItems($id)),
                'rows' => $chunks,
            ];
        }

        foreach ($this->items as $item) {
            $rows[] = $item;
        }

        return view('native.shopping', [
            'grouped' => $grouped,
            'rows' => $rows,
            'recipeImage' => public_path('images/recipe-placeholder.png'),
        ]);
    }
}
