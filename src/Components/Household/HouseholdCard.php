<?php

namespace HomeSide\NativeUi\Components\Household;

use HomeSide\NativeUi\Support\Icon\IconCatalog;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-household-card — household card with active state and quick actions.
 * Props: householdId, name, active, icon, coverSource, memberCountLabel
 * Events: open-requested (id), select-requested (id), invite-requested (id)
 */
final class HouseholdCard extends NativeComponent
{
    public string $householdId = '';

    public string $name = '';

    public bool $active = false;

    public string $icon = 'home';

    public string $coverSource = '';

    public string $memberCountLabel = '';

    public function requestOpen(): void
    {
        if ($this->householdId !== '') {
            $this->emit('open-requested', $this->householdId);
        }
    }

    public function requestSelect(): void
    {
        if ($this->householdId !== '' && ! $this->active) {
            $this->emit('select-requested', $this->householdId);
        }
    }

    public function requestInvite(): void
    {
        if ($this->householdId !== '') {
            $this->emit('invite-requested', $this->householdId);
        }
    }

    public function render(): View
    {
        return view('homeside-ui::components.household.household-card', [
            'iconName' => IconCatalog::resolve($this->icon),
        ]);
    }
}
