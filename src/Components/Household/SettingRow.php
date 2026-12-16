<?php

namespace HomeSide\NativeUi\Components\Household;

use HomeSide\NativeUi\Support\Icon\IconCatalog;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-setting-row — tappable settings row.
 * Props: settingId, title, subtitle, icon, valueLabel, enabled
 * Events: pressed (id)
 */
final class SettingRow extends NativeComponent
{
    public string $settingId = '';

    public string $title = '';

    public string $subtitle = '';

    public string $icon = 'settings';

    public string $valueLabel = '';

    public bool $enabled = true;

    public function press(): void
    {
        if (! $this->enabled || $this->settingId === '') {
            return;
        }

        $this->emit('pressed', $this->settingId);
    }

    public function render(): View
    {
        return view('homeside-ui::components.household.setting-row', [
            'iconName' => $this->icon === '' ? '' : IconCatalog::resolve($this->icon),
        ]);
    }
}
