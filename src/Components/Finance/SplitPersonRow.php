<?php

namespace HomeSide\NativeUi\Components\Finance;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-split-person-row — split participant with selection and removal.
 * Props: participantId, displayName, amountLabel, selected, removable
 * Events: toggle-requested (id), remove-requested (id)
 */
final class SplitPersonRow extends NativeComponent
{
    public string $participantId = '';

    public string $displayName = '';

    public string $amountLabel = '';

    public bool $selected = true;

    public bool $removable = false;

    public function requestToggle(): void
    {
        if ($this->participantId === '') {
            return;
        }

        $this->emit('toggle-requested', $this->participantId);
    }

    public function requestRemove(): void
    {
        if ($this->participantId === '' || ! $this->removable) {
            return;
        }

        $this->emit('remove-requested', $this->participantId);
    }

    public function initials(): string
    {
        $name = trim($this->displayName);

        return $name === '' ? '?' : mb_strtoupper(mb_substr($name, 0, 1));
    }

    public function render(): View
    {
        return view('homeside-ui::components.finance.split-person-row', ['initials' => $this->initials()]);
    }
}
