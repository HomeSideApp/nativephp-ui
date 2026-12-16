<?php

declare(strict_types=1);

namespace App\NativeComponents;

use App\Support\ThemeSync;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

final class FormsScreen extends NativeComponent
{
    public string $lastEvent = 'none';

    public string $fieldValue = '';

    public string $selectValue = 'a';

    public bool $toggleValue = false;

    public string $searchValue = '';

    public bool $bought = true;

    public int $quantity = 4;

    public string $categoryColor = '#42A5F5';

    public string $date = '2026-12-16';

    public bool $selectOpen = false;

    public bool $errorSelectOpen = false;

    public bool $dateOpen = false;

    public int $viewYear = 2026;

    public int $viewMonth = 12;

    public function mount(): void
    {
        ThemeSync::ensure();
    }

    public function toggleSelect(): void
    {
        $this->selectOpen = ! $this->selectOpen;
    }

    public function dismissSelect(): void
    {
        $this->selectOpen = false;
    }

    public function toggleErrorSelect(): void
    {
        $this->errorSelectOpen = ! $this->errorSelectOpen;
    }

    public function dismissErrorSelect(): void
    {
        $this->errorSelectOpen = false;
    }

    public function toggleDate(): void
    {
        $this->dateOpen = ! $this->dateOpen;
    }

    public function dismissDate(): void
    {
        $this->dateOpen = false;
    }

    public function onDateViewChanged(int $year, int $month): void
    {
        $this->viewYear = $year;
        $this->viewMonth = $month;
    }

    public function changeDateMonth(int $delta): void
    {
        $month = $this->viewMonth + $delta;
        $year = $this->viewYear;

        if ($month < 1) {
            $month = 12;
            $year--;
        } elseif ($month > 12) {
            $month = 1;
            $year++;
        }

        $this->viewMonth = $month;
        $this->viewYear = $year;
    }

    public function goBack(): void
    {
        $this->back();
    }

    public function onFieldChanged(string $value): void
    {
        $this->fieldValue = $value;
        $this->lastEvent = 'hs-field: value-changed='.$value;
    }

    public function onSelectChanged(string $id): void
    {
        $this->selectValue = $id;
        $this->selectOpen = false;
        $this->lastEvent = 'hs-select-field: value-changed='.$id;
    }

    public function onErrorSelectChanged(string $id): void
    {
        $this->errorSelectOpen = false;
        $this->lastEvent = 'hs-select-field (error): value-changed='.$id;
    }

    public function onToggleChanged(bool $value): void
    {
        $this->toggleValue = $value;
        $this->lastEvent = 'hs-toggle: value-changed='.($value ? 'true' : 'false');
    }

    public function onSearchChanged(string $value): void
    {
        $this->searchValue = $value;
        $this->lastEvent = 'hs-search-bar: value-changed='.$value;
    }

    public function onSearchCleared(): void
    {
        $this->searchValue = '';
        $this->lastEvent = 'hs-search-bar: cleared';
    }

    public function onBoughtToggled(string $id): void
    {
        $this->bought = ! $this->bought;
        $this->lastEvent = 'hs-checkbox-row: toggle-requested='.$id;
    }

    public function onQuantityChanged(int $value): void
    {
        $this->quantity = $value;
        $this->lastEvent = 'hs-stepper: value-changed='.$value;
    }

    public function onColorChanged(string $hex): void
    {
        $this->categoryColor = $hex;
        $this->lastEvent = 'hs-color-picker: value-changed='.$hex;
    }

    public function onDateChanged(string $value): void
    {
        $this->date = $value;
        $this->dateOpen = false;
        $this->lastEvent = 'hs-date-field: value-changed='.$value;
    }

    public function render(): View
    {
        return view('native.forms', [
            'selectOptions' => [
                ['id' => 'a', 'label' => 'Option A'],
                ['id' => 'b', 'label' => 'Option B'],
                ['id' => 'c', 'label' => 'Option C'],
            ],
            'swatches' => [
                ['hex' => '#42A5F5', 'label' => 'Azul'],
                ['hex' => '#26A69A', 'label' => 'Verde'],
                ['hex' => '#FFA726', 'label' => 'Naranja'],
                ['hex' => '#EF5350', 'label' => 'Rojo'],
                ['hex' => '#AB47BC', 'label' => 'Morado'],
                ['hex' => '#9CCC65', 'label' => 'Lima'],
                ['hex' => 'not-a-hex', 'label' => 'Inválido'],
            ],
        ]);
    }
}
