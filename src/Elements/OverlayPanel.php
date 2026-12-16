<?php

namespace HomeSide\NativeUi\Elements;

use Native\Mobile\Edge\CallbackRegistry;
use Native\Mobile\Edge\Element;

/**
 * hs_overlay_panel — Level B container that floats its children attached to
 * its own anchor box: zero gap, width = anchor width, configurable corner
 * radii. Solves what native:popover cannot (it always adds an 8dp gap and a
 * fixed 24dp radius from the vendor surface).
 *
 * Props: visible (bool), corner_top (dp), corner_bottom (dp)
 * Events: dismissed (@dismiss through onDismiss)
 */
final class OverlayPanel extends Element
{
    protected string $type = 'hs_overlay_panel';

    /** @var array<string, mixed> */
    private array $panelProps = [];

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

        if (isset($attrs['corner-top'])) {
            $this->cornerTop((int) $attrs['corner-top']);
        }

        if (isset($attrs['corner-bottom'])) {
            $this->cornerBottom((int) $attrs['corner-bottom']);
        }
    }

    public function visible(bool $value = true): static
    {
        $this->panelProps['visible'] = $value;

        return $this;
    }

    public function cornerTop(int $dp): static
    {
        $this->panelProps['corner_top'] = max(0, min(32, $dp));

        return $this;
    }

    public function cornerBottom(int $dp): static
    {
        $this->panelProps['corner_bottom'] = max(0, min(32, $dp));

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
            'visible' => (bool) ($this->panelProps['visible'] ?? false),
            'corner_top' => (int) ($this->panelProps['corner_top'] ?? 0),
            'corner_bottom' => (int) ($this->panelProps['corner_bottom'] ?? 12),
        ];

        if ($this->dismissCallback !== null) {
            $props['on_dismiss'] = $registry->register($this->dismissCallback);
        }

        return $props;
    }
}
