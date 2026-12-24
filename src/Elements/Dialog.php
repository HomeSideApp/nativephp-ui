<?php

namespace HomeSide\NativeUi\Elements;

use Native\Mobile\Edge\CallbackRegistry;
use Native\Mobile\Edge\Element;

/**
 * hs_dialog — Level B container that presents its children in a centred card
 * over a dimmed scrim (design kit: Modal / confirmación de eliminación).
 * Solves what native:modal cannot: that one paints a full-screen opaque
 * surface instead of a dialog card over the current screen.
 *
 * Props: visible (bool), dismissible (bool), corner_radius (dp), scrim_opacity (0-100)
 * Events: dismissed (@dismiss through onDismiss)
 */
final class Dialog extends Element
{
    protected string $type = 'hs_dialog';

    /** @var array<string, mixed> */
    private array $dialogProps = [];

    private ?string $dismissCallback = null;

    public static function make(): static
    {
        return new self;
    }

    public function applyAttributes(array $attrs): void
    {
        if (array_key_exists('visible', $attrs)) {
            $this->visible(filter_var($attrs['visible'], FILTER_VALIDATE_BOOLEAN));
        }

        if (array_key_exists('dismissible', $attrs)) {
            $this->dismissible(filter_var($attrs['dismissible'], FILTER_VALIDATE_BOOLEAN));
        }

        if (isset($attrs['corner-radius'])) {
            $this->cornerRadius((int) $attrs['corner-radius']);
        }

        if (isset($attrs['scrim-opacity'])) {
            $this->scrimOpacity((int) $attrs['scrim-opacity']);
        }
    }

    public function visible(bool $value = true): static
    {
        $this->dialogProps['visible'] = $value;

        return $this;
    }

    public function dismissible(bool $value = true): static
    {
        $this->dialogProps['dismissible'] = $value;

        return $this;
    }

    public function cornerRadius(int $dp): static
    {
        $this->dialogProps['corner_radius'] = max(0, min(32, $dp));

        return $this;
    }

    public function scrimOpacity(int $percent): static
    {
        $this->dialogProps['scrim_opacity'] = max(0, min(100, $percent));

        return $this;
    }

    public function onDismiss(string $method): static
    {
        $this->dismissCallback = $method;

        return $this;
    }

    protected function resolveProps(CallbackRegistry $registry): array
    {
        $props = [
            'visible' => (bool) ($this->dialogProps['visible'] ?? false),
            'dismissible' => (bool) ($this->dialogProps['dismissible'] ?? true),
            'corner_radius' => (int) ($this->dialogProps['corner_radius'] ?? 16),
            'scrim_opacity' => (int) ($this->dialogProps['scrim_opacity'] ?? 50),
        ];

        if ($this->dismissCallback !== null) {
            $props['on_dismiss'] = $registry->register($this->dismissCallback);
        }

        return $props;
    }
}
