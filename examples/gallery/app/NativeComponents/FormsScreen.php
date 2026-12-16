<?php

declare(strict_types=1);

namespace App\NativeComponents;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

final class FormsScreen extends NativeComponent
{
    public string $lastEvent = 'none';

    public string $fieldValue = '';

    public string $selectValue = 'a';

    public bool $toggleValue = false;

    public string $searchValue = '';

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
        $this->lastEvent = 'hs-select-field: value-changed='.$id;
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

    public function render(): View
    {
        return view('native.forms', [
            'selectOptions' => [
                ['id' => 'a', 'label' => 'Option A'],
                ['id' => 'b', 'label' => 'Option B'],
                ['id' => 'c', 'label' => 'Option C'],
            ],
        ]);
    }
}
