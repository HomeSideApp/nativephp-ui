<?php

declare(strict_types=1);

namespace App\NativeComponents;

use App\Support\ThemeSync;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * /gallery/alerts — the "Alertas y notificaciones" design as controlled state:
 * a stack of toasts of every tone, spawn controls, dismiss, undo and retry.
 */
final class AlertsScreen extends NativeComponent
{
    /** @var array<int, array{id: int, tone: string, title: string, description: string, action: string}> */
    public array $toasts = [];

    public int $nextId = 1;

    public string $lastEvent = 'none';

    public function mount(): void
    {
        ThemeSync::ensure();
        $this->resetToasts();
    }

    public function goBack(): void
    {
        $this->back();
    }

    public function resetToasts(): void
    {
        $this->toasts = [];
        $this->nextId = 1;

        foreach (['error', 'warning', 'deleted', 'success'] as $tone) {
            $this->spawn($tone);
        }
    }

    public function spawnSuccess(): void
    {
        $this->spawn('success');
    }

    public function spawnDeleted(): void
    {
        $this->spawn('deleted');
    }

    public function spawnWarning(): void
    {
        $this->spawn('warning');
    }

    public function spawnError(): void
    {
        $this->spawn('error');
    }

    public function dismissToast(int $id): void
    {
        $this->toasts = array_values(array_filter(
            $this->toasts,
            fn (array $toast): bool => $toast['id'] !== $id
        ));
        $this->lastEvent = 'hs-toast: dismissed #'.$id;
    }

    public function undoToast(int $id): void
    {
        $this->dismissToast($id);
        $this->spawn('success');
        $this->lastEvent = 'hs-toast: undo #'.$id;
    }

    public function retryToast(int $id): void
    {
        $this->dismissToast($id);
        $this->spawn('warning');
        $this->lastEvent = 'hs-toast: retry #'.$id;
    }

    private function spawn(string $tone): void
    {
        $templates = [
            'success' => ['Producto añadido', 'Piñones (30 g) se guardó en la lista', ''],
            'deleted' => ['Elemento eliminado', 'Leche (2 L) se quitó de Compra', 'Deshacer'],
            'warning' => ['Sin conexión', 'Cambios guardados en local', ''],
            'error' => ['No se pudo guardar', 'Error de red al sincronizar', 'Reintentar'],
        ];

        [$title, $description, $action] = $templates[$tone] ?? $templates['warning'];

        $this->toasts[] = [
            'id' => $this->nextId,
            'tone' => $tone,
            'title' => $title,
            'description' => $description,
            'action' => $action,
        ];

        $this->nextId++;
    }

    public function render(): View
    {
        return view('native.alerts');
    }
}
