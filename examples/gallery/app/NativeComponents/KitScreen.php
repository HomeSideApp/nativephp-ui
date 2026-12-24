<?php

declare(strict_types=1);

namespace App\NativeComponents;

use App\Support\ThemeSync;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * KitT0: hs-multiselect, hs-avatar, hs-skeleton, hs-spinner, hs-sheet-header,
 * hs-bottom-actions y el patrón de sheet content-sized (detents="fit").
 */
final class KitScreen extends NativeComponent
{
    public function mount(): void
    {
        ThemeSync::ensure();
    }

    public string $lastEvent = 'none';

    public int $count = 0;

    public bool $sheetVisible = false;

    public bool $confirmVisible = false;

    public bool $dialogVisible = false;

    public string $listName = 'Compra semanal';

    public string $listIcon = 'shopping-basket';

    /** @var list<string> */
    public array $listIcons = ['shopping-basket', 'home', 'trees', 'bag', 'utensils', 'sparkles', 'lock', 'heart'];

    public bool $multiExpanded = false;

    public string $multiSearch = '';

    /** @var list<string> */
    public array $multiValues = ['debit-card'];

    public function goBack(): void
    {
        $this->back();
    }

    /** @return list<array{id: string, label: string}> */
    public function methodOptions(): array
    {
        return [
            ['id' => 'debit-card', 'label' => 'Tarjeta de débito'],
            ['id' => 'credit-card', 'label' => 'Tarjeta de crédito'],
            ['id' => 'bank-transfer', 'label' => 'Transferencia bancaria'],
            ['id' => 'bizum', 'label' => 'Bizum'],
            ['id' => 'cash', 'label' => 'Efectivo'],
            ['id' => 'crypto', 'label' => 'Cripto'],
        ];
    }

    public function toggleMulti(): void
    {
        $this->multiExpanded = ! $this->multiExpanded;
        $this->log('hs-multiselect: toggle-requested');
    }

    public function dismissMulti(): void
    {
        $this->multiExpanded = false;
        $this->log('hs-multiselect: dismissed');
    }

    public function setMultiSearch(string $value): void
    {
        $this->multiSearch = $value;
        $this->log('hs-multiselect: search-changed '.$value);
    }

    /** @param array<int, mixed> $values */
    public function setMultiValues(array $values): void
    {
        $this->multiValues = array_values(array_map(static fn ($value): string => (string) $value, $values));
        $this->log('hs-multiselect: value-changed '.implode(',', $this->multiValues));
    }

    public function clearMulti(): void
    {
        $this->multiValues = [];
        $this->log('hs-multiselect: cleared');
    }

    public function headerDismissed(): void
    {
        $this->log('hs-sheet-header: dismissed');
    }

    public function openSheet(): void
    {
        $this->sheetVisible = true;
    }

    public function closeSheet(): void
    {
        $this->sheetVisible = false;
        $this->log('sheet: dismissed');
    }

    public function saveSheet(): void
    {
        $this->sheetVisible = false;
        $this->log('hs-bottom-actions: primary-requested');
    }

    public function cancelSheet(): void
    {
        $this->sheetVisible = false;
        $this->log('hs-bottom-actions: secondary-requested');
    }

    public function openDialog(): void
    {
        $this->dialogVisible = true;
    }

    public function closeDialog(): void
    {
        $this->dialogVisible = false;
        $this->log('hs-dialog: dismissed');
    }

    public function saveDialog(): void
    {
        $this->dialogVisible = false;
        $this->log('hs-dialog: saved '.$this->listName);
    }

    public function deleteFromDialog(): void
    {
        $this->dialogVisible = false;
        $this->log('hs-dialog: delete requested');
    }

    public function setListName(string $value): void
    {
        $this->listName = $value;
    }

    public function setListIcon(string $value): void
    {
        $this->listIcon = $value;
    }

    public function openConfirm(): void
    {
        $this->confirmVisible = true;
    }

    public function confirmDialog(): void
    {
        $this->confirmVisible = false;
        $this->log('hs-confirm-dialog: confirmed');
    }

    public function dismissDialog(): void
    {
        $this->confirmVisible = false;
        $this->log('hs-confirm-dialog: dismissed');
    }

    private function log(string $event): void
    {
        $this->lastEvent = $event;
        $this->count++;
    }

    public function render(): View
    {
        return view('native.kit', ['methods' => $this->methodOptions()]);
    }
}
