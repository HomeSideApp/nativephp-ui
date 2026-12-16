<?php

namespace HomeSide\NativeUi\Components\Navigation;

use HomeSide\NativeUi\Support\Icon\IconCatalog;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-dropdown-menu — overlay menu panel for hs-dropdown.
 *
 * EDGE rejects slots and a tall absolute child grows a stack, so the menu is a
 * separate component the screen renders in its own absolute overlay layer
 * (same pattern as hs-toast). It renders nothing when `expanded` is false.
 *
 * Props: options ([{id,label,icon?}]), value, actionLabel, expanded
 * Events: select-requested (string id), action-requested
 */
final class DropdownMenu extends NativeComponent
{
    /** @var array<int, array{id?: string, label?: string, icon?: string}> */
    public array $options = [];

    public string $value = '';

    public string $actionLabel = '';

    public bool $expanded = false;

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
        return view('homeside-ui::components.navigation.dropdown-menu', [
            'normalized' => $this->normalizedOptions(),
        ]);
    }
}
