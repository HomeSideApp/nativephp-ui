<?php

namespace HomeSide\NativeUi\Components\Household;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-member-row — household member with role and manage action.
 * Props: memberId, displayName, roleLabel, avatarSource, canManage
 * Events: manage-requested (id)
 */
final class MemberRow extends NativeComponent
{
    public string $memberId = '';

    public string $displayName = '';

    public string $roleLabel = '';

    public string $avatarSource = '';

    public bool $canManage = false;

    public function requestManage(): void
    {
        if ($this->memberId === '' || ! $this->canManage) {
            return;
        }

        $this->emit('manage-requested', $this->memberId);
    }

    public function initials(): string
    {
        $name = trim($this->displayName);

        return $name === '' ? '?' : mb_strtoupper(mb_substr($name, 0, 1));
    }

    public function render(): View
    {
        return view('homeside-ui::components.household.member-row', ['initials' => $this->initials()]);
    }
}
