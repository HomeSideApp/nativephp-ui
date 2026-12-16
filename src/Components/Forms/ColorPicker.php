<?php

namespace HomeSide\NativeUi\Components\Forms;

use HomeSide\NativeUi\Support\Color\Contrast;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-color-picker — category colour swatches (application data, validated hex).
 *
 * Props: label, colors ([{hex, label}]), value (#RRGGBB), columns (default 6)
 * Events: value-changed (string hex, uppercase)
 */
final class ColorPicker extends NativeComponent
{
    public string $label = '';

    /** @var array<int, array{hex?: string, label?: string}> */
    public array $colors = [];

    public string $value = '';

    public int $columns = 6;

    /**
     * Valid swatches only, with their flat index for the press callback.
     *
     * @return list<array{hex: string, label: string, index: int}>
     */
    public function normalizedColors(): array
    {
        $out = [];

        foreach ($this->colors as $color) {
            if (! is_array($color) || ! isset($color['hex']) || ! Contrast::isValidHex($color['hex'])) {
                continue;
            }

            $out[] = [
                'hex' => strtoupper((string) $color['hex']),
                'label' => isset($color['label']) ? (string) $color['label'] : strtoupper((string) $color['hex']),
                'index' => count($out),
            ];
        }

        return $out;
    }

    public function choose(int $index): void
    {
        $colors = $this->normalizedColors();

        if (! isset($colors[$index])) {
            return;
        }

        if ($colors[$index]['hex'] === strtoupper($this->value)) {
            return;
        }

        $this->emit('value-changed', $colors[$index]['hex']);
    }

    public function render(): View
    {
        $colors = $this->normalizedColors();
        $columns = max(1, min(8, $this->columns));

        return view('homeside-ui::components.forms.color-picker', [
            'rows' => array_chunk($colors, $columns),
            'selectedHex' => strtoupper($this->value),
        ]);
    }
}
