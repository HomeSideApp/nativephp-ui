<?php

namespace HomeSide\NativeUi\Components\Forms;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-select-field — single choice from [{id, label}] options.
 *
 * mobile-ui's native:select only accepts a list of strings (one value per
 * option, Select.php options()), which cannot represent id != label. This
 * component therefore renders a controlled radio-style option list with the
 * same contract and emits value-changed(id).
 *
 * Props: label, options ([{id,label}]), value (id), error
 * Events: value-changed(string id)
 */
final class SelectField extends NativeComponent
{
    public string $label = '';

    /** @var array<int, array{id: string, label: string}> */
    public array $options = [];

    public string $value = '';

    public string $error = '';

    /** @return array<int, array{id: string, label: string}> */
    public function normalizedOptions(): array
    {
        $normalized = [];

        foreach ($this->options as $option) {
            if (is_array($option) && isset($option['id'], $option['label'])) {
                $normalized[] = ['id' => (string) $option['id'], 'label' => (string) $option['label']];
            }
        }

        return $normalized;
    }

    public function choose(int $index): void
    {
        $options = $this->normalizedOptions();

        if (! isset($options[$index])) {
            return;
        }

        if ($options[$index]['id'] === $this->value) {
            return;
        }

        $this->emit('value-changed', $options[$index]['id']);
    }

    public function render(): View
    {
        return view('homeside-ui::components.forms.select-field', [
            'normalized' => $this->normalizedOptions(),
        ]);
    }
}
