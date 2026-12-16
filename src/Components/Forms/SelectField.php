<?php

namespace HomeSide\NativeUi\Components\Forms;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-select-field — trigger field with an overlay option list (native:popover),
 * matching the HomeSide select prototype.
 *
 * Props: label, options ([{id,label}]), value (id), placeholder, error, expanded
 * Events: toggle-requested, value-changed (string id), dismissed
 */
final class SelectField extends NativeComponent
{
    public string $label = '';

    /** @var array<int, array{id?: string, label?: string}> */
    public array $options = [];

    public string $value = '';

    public string $placeholder = 'Seleccionar';

    public string $error = '';

    public bool $expanded = false;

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

    public function selectedLabel(): string
    {
        foreach ($this->normalizedOptions() as $option) {
            if ($option['id'] === $this->value) {
                return $option['label'];
            }
        }

        return '';
    }

    public function requestToggle(): void
    {
        $this->emit('toggle-requested');
    }

    public function choose(int $index): void
    {
        $options = $this->normalizedOptions();

        if (! isset($options[$index]) || $options[$index]['id'] === $this->value) {
            return;
        }

        $this->emit('value-changed', $options[$index]['id']);
    }

    public function dismiss(): void
    {
        $this->emit('dismissed');
    }

    public function render(): View
    {
        return view('homeside-ui::components.forms.select-field', [
            'normalized' => $this->normalizedOptions(),
            'selected' => $this->selectedLabel(),
        ]);
    }
}
