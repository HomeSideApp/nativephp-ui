<?php

namespace HomeSide\NativeUi\Components\Household;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-invitation-row — pending invitation/request with available actions.
 * Props: invitationId, label, statusLabel, availableActions ([string id or {id,label}])
 * Events: action-requested (id, action)
 */
final class InvitationRow extends NativeComponent
{
    public string $invitationId = '';

    public string $label = '';

    public string $statusLabel = '';

    /** @var array<int, string|array{id?: string, label?: string}> */
    public array $availableActions = [];

    /** @return list<array{id: string, label: string}> */
    public function normalizedActions(): array
    {
        $out = [];

        foreach ($this->availableActions as $action) {
            if (is_string($action) && $action !== '') {
                $out[] = ['id' => $action, 'label' => $this->labelFor($action)];
            } elseif (is_array($action) && isset($action['id'])) {
                $out[] = ['id' => (string) $action['id'], 'label' => (string) ($action['label'] ?? $this->labelFor((string) $action['id']))];
            }
        }

        return $out;
    }

    public function requestAction(int $index): void
    {
        if ($this->invitationId === '') {
            return;
        }

        $actions = $this->normalizedActions();

        if (isset($actions[$index])) {
            $this->emit('action-requested', $this->invitationId, $actions[$index]['id']);
        }
    }

    private function labelFor(string $action): string
    {
        return match ($action) {
            'accept' => 'Aceptar',
            'reject' => 'Rechazar',
            'resend' => 'Reenviar',
            'cancel' => 'Cancelar',
            'revoke' => 'Revocar',
            default => ucfirst(str_replace('_', ' ', $action)),
        };
    }

    public function render(): View
    {
        return view('homeside-ui::components.household.invitation-row', [
            'actions' => $this->normalizedActions(),
        ]);
    }
}
