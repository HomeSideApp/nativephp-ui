<?php

namespace HomeSide\NativeUi\Components\Forms;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-search-bar — search input with clear affordance.
 *
 * Props: value, placeholder, loading, enabled
 * Events: value-changed(string), cleared, submitted(string)
 */
final class SearchBar extends NativeComponent
{
    public string $value = '';

    public string $placeholder = 'Buscar';

    public string $label = '';

    public bool $loading = false;

    public bool $enabled = true;

    public string $icon = 'search';

    public bool $compact = false;

    public function handleChange(string $value): void
    {
        if (! $this->enabled) {
            return;
        }

        $this->emit('value-changed', $value);
    }

    public function handleSubmit(string $value = ''): void
    {
        if (! $this->enabled) {
            return;
        }

        $this->emit('submitted', $value !== '' ? $value : $this->value);
    }

    public function requestClear(): void
    {
        if (! $this->enabled || $this->value === '') {
            return;
        }

        $this->emit('cleared');
    }

    public function render(): View
    {
        return view('homeside-ui::components.forms.search-bar');
    }
}
