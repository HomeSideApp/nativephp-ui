<?php

namespace HomeSide\NativeUi\Components\Navigation;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-segmented-tabs — two-or-more way switcher.
 *
 * Props: options ([{id,label}]), value (id), enabled
 * Events: value-changed(string id)
 */
final class SegmentedTabs extends NativeComponent
{
    /** @var array<int, array{id: string, label: string}> */
    public array $options = [];

    public string $value = '';

    public bool $enabled = true;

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

    public function select(int $index): void
    {
        if (! $this->enabled) {
            return;
        }

        $options = $this->normalizedOptions();

        if (! isset($options[$index]) || $options[$index]['id'] === $this->value) {
            return;
        }

        $this->emit('value-changed', $options[$index]['id']);
    }

    public function render(): View
    {
        return view('homeside-ui::components.navigation.segmented-tabs', [
            'normalized' => $this->normalizedOptions(),
        ]);
    }
}
