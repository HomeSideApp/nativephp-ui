<?php

namespace HomeSide\NativeUi\Components\Forms;

use HomeSide\NativeUi\Support\Icon\IconCatalog;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-attachment-row — file/photo attachment with status and remove.
 * Props: itemId, filename, kind (file|image|pdf|receipt), sizeLabel, status (idle|uploading|ready|error)
 * Events: open-requested (id), remove-requested (id)
 */
final class AttachmentRow extends NativeComponent
{
    public string $itemId = '';

    public string $filename = '';

    public string $kind = 'file';

    public string $sizeLabel = '';

    public string $status = 'ready';

    public function requestOpen(): void
    {
        if ($this->itemId === '') {
            return;
        }

        $this->emit('open-requested', $this->itemId);
    }

    public function requestRemove(): void
    {
        if ($this->itemId === '') {
            return;
        }

        $this->emit('remove-requested', $this->itemId);
    }

    public function icon(): string
    {
        return IconCatalog::resolve(match ($this->kind) {
            'image' => 'image',
            'receipt' => 'receipt',
            default => 'paperclip',
        });
    }

    public function render(): View
    {
        return view('homeside-ui::components.forms.attachment-row', [
            'icon' => $this->icon(),
        ]);
    }
}
