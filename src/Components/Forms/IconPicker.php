<?php

namespace HomeSide\NativeUi\Components\Forms;

use HomeSide\NativeUi\Support\Icon\IconCatalog;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-icon-picker — grid of catalog icons with a single selection.
 * Props: icons ([names]), selected, columns (default 6)
 * Events: selected (string name) — only allowlisted names are selectable.
 */
final class IconPicker extends NativeComponent
{
    /** @var array<int, string> */
    public array $icons = [];

    public string $selected = '';

    public int $columns = 6;

    /** @return list<string> */
    public function normalizedIcons(): array
    {
        $out = [];

        foreach ($this->icons as $name) {
            if (is_string($name) && IconCatalog::has($name)) {
                $out[] = $name;
            }
        }

        return $out;
    }

    public function select(int $index): void
    {
        $icons = $this->normalizedIcons();

        if (! isset($icons[$index]) || $icons[$index] === $this->selected) {
            return;
        }

        $this->emit('selected', $icons[$index]);
    }

    public function render(): View
    {
        $icons = $this->normalizedIcons();
        $columns = max(1, min(8, $this->columns));

        $rows = [];

        foreach (array_chunk($icons, $columns) as $chunk) {
            $rows[] = array_map(fn (string $name): array => [
                'name' => $name,
                'index' => array_search($name, $icons, true),
                'selected' => $name === $this->selected,
            ], $chunk);
        }

        return view('homeside-ui::components.forms.icon-picker', ['rows' => $rows]);
    }
}
