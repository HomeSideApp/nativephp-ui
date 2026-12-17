<?php

namespace HomeSide\NativeUi\Components\Shopping;

use HomeSide\NativeUi\Support\Icon\IconCatalog;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-list-card — shopping list summary for the "Mis listas" screen.
 * Props: listId, title, subtitle, scopeLabel, pendingLabel, coverSource, icon, scopeIcon,
 *        openLabel, editLabel, deleteLabel
 * Events: open-requested (id), edit-requested (id), delete-requested (id)
 */
final class ListCard extends NativeComponent
{
    public string $listId = '';

    public string $title = '';

    public string $subtitle = '';

    public string $scopeLabel = '';

    public string $pendingLabel = '';

    public string $coverSource = '';

    public string $icon = 'shopping-basket';

    public string $scopeIcon = 'home';

    public string $openLabel = 'Abrir lista';

    public string $editLabel = 'Editar lista';

    public string $deleteLabel = 'Eliminar lista';

    public function requestOpen(): void
    {
        if ($this->listId !== '') {
            $this->emit('open-requested', $this->listId);
        }
    }

    public function requestEdit(): void
    {
        if ($this->listId !== '') {
            $this->emit('edit-requested', $this->listId);
        }
    }

    public function requestDelete(): void
    {
        if ($this->listId !== '') {
            $this->emit('delete-requested', $this->listId);
        }
    }

    public function render(): View
    {
        return view('homeside-ui::components.shopping.list-card', [
            'iconName' => IconCatalog::resolve($this->icon),
            'scopeIconName' => IconCatalog::resolve($this->scopeIcon),
        ]);
    }
}
