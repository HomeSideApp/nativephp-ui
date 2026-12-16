<?php

namespace HomeSide\NativeUi\Components\Navigation;

use HomeSide\NativeUi\Support\Icon\IconCatalog;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-dropdown — trigger with a controlled overlay menu (household switcher).
 *
 * Props: label, icon, options ([{id,label,icon?}]), value, actionLabel, expanded
 * Events: toggle-requested, select-requested (string id), action-requested
 */
final class Dropdown extends NativeComponent
{
    public string $label = '';

    public string $icon = 'users';

    /** @var array<int, array{id?: string, label?: string, icon?: string}> */
    public array $options = [];

    public string $value = '';

    public string $actionLabel = '';

    public bool $expanded = false;

    public function resolvedIcon(): string
    {
        return IconCatalog::resolve($this->icon);
    }

    /** @return list<array{id: string, label: string, icon: string}> */
    public function normalizedOptions(): array
    {
        $out = [];

        foreach ($this->options as $option) {
            if (is_array($option) && isset($option['id'], $option['label'])) {
                $out[] = [
                    'id' => (string) $option['id'],
                    'label' => (string) $option['label'],
                    'icon' => isset($option['icon']) && is_string($option['icon']) && $option['icon'] !== ''
                        ? IconCatalog::resolve($option['icon'])
                        : 'home',
                ];
            }
        }

        return $out;
    }

    public function requestToggle(): void
    {
        $this->emit('toggle-requested');
    }

    public function choose(int $index): void
    {
        $options = $this->normalizedOptions();

        if (! isset($options[$index])) {
            return;
        }

        $this->emit('select-requested', $options[$index]['id']);
    }

    public function requestAction(): void
    {
        if ($this->actionLabel === '') {
            return;
        }

        $this->emit('action-requested');
    }

    public function render(): View
    {
        return view('homeside-ui::components.navigation.dropdown', [
            'resolvedIconName' => $this->resolvedIcon(),
            'normalized' => $this->normalizedOptions(),
        ]);
    }
}
