<?php

namespace HomeSide\NativeUi\Components\Forms;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-multiselect — trigger with selected chips and a searchable option list
 * (native:hs-overlay-panel), matching the HomeSide multiselect prototype.
 *
 * Props: label, options ([{id,label}]), values (list of selected ids), placeholder,
 *        searchPlaceholder, emptyLabel, clearLabel, error, expanded, search
 * Events: toggle-requested, value-changed (list of ids), search-changed (string),
 *         cleared, dismissed
 */
final class MultiSelect extends NativeComponent
{
    public string $label = '';

    /** @var array<int, array{id?: string, label?: string}> */
    public array $options = [];

    /** @var array<int, string> */
    public array $values = [];

    public string $placeholder = 'Seleccionar';

    public string $searchPlaceholder = 'Buscar…';

    public string $emptyLabel = 'Sin resultados.';

    public string $clearLabel = 'Limpiar';

    public string $error = '';

    public bool $expanded = false;

    public string $search = '';

    /** @return list<array{id: string, label: string}> */
    public function normalizedOptions(): array
    {
        $out = [];

        foreach ($this->options as $option) {
            if (is_array($option) && isset($option['id'], $option['label'])) {
                $out[] = ['id' => (string) $option['id'], 'label' => (string) $option['label']];
            }
        }

        return $out;
    }

    /** @return list<string> */
    public function selectedIds(): array
    {
        $ids = [];

        foreach ($this->values as $value) {
            if (is_string($value) || is_int($value)) {
                $ids[] = (string) $value;
            }
        }

        return array_values(array_unique($ids));
    }

    /** @return list<array{id: string, label: string}> */
    public function selectedChips(): array
    {
        $byId = [];

        foreach ($this->normalizedOptions() as $option) {
            $byId[$option['id']] = $option;
        }

        $chips = [];

        foreach ($this->selectedIds() as $id) {
            if (isset($byId[$id])) {
                $chips[] = $byId[$id];
            }
        }

        return $chips;
    }

    /** @return list<array{id: string, label: string, selected: bool}> */
    public function filteredOptions(): array
    {
        $needle = $this->normalize($this->search);
        $selected = $this->selectedIds();
        $out = [];

        foreach ($this->normalizedOptions() as $option) {
            if ($needle !== '' && ! str_contains($this->normalize($option['label']), $needle)) {
                continue;
            }

            $out[] = [
                'id' => $option['id'],
                'label' => $option['label'],
                'selected' => in_array($option['id'], $selected, true),
            ];
        }

        return $out;
    }

    public function summary(): string
    {
        $count = count($this->selectedChips());

        return $count === 1 ? '1 seleccionado' : $count.' seleccionados';
    }

    private function normalize(string $value): string
    {
        $lower = mb_strtolower(trim($value));

        return str_replace(
            ['á', 'é', 'í', 'ó', 'ú', 'ü', 'ñ'],
            ['a', 'e', 'i', 'o', 'u', 'u', 'n'],
            $lower,
        );
    }

    public function requestToggle(): void
    {
        $this->emit('toggle-requested');
    }

    public function dismiss(): void
    {
        $this->emit('dismissed');
    }

    public function handleSearch(string $value): void
    {
        $this->emit('search-changed', $value);
    }

    public function choose(string $id): void
    {
        $ids = $this->selectedIds();

        if (in_array($id, $ids, true)) {
            $ids = array_values(array_filter($ids, static fn (string $item): bool => $item !== $id));
        } else {
            $ids[] = $id;
        }

        $this->emit('value-changed', $ids);
    }

    public function clear(): void
    {
        $this->emit('cleared');
    }

    public function render(): View
    {
        return view('homeside-ui::components.forms.multi-select', [
            'chips' => $this->selectedChips(),
            'filtered' => $this->filteredOptions(),
            'summary' => $this->summary(),
        ]);
    }
}
