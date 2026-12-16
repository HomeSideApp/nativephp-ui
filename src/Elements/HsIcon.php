<?php

namespace HomeSide\NativeUi\Elements;

use HomeSide\NativeUi\Support\Icon\IconCatalog;
use HomeSide\NativeUi\Support\Icon\IconTint;
use Native\Mobile\Edge\CallbackRegistry;
use Native\Mobile\Edge\Element;

/**
 * hs_icon — Level B native element (Android Kotlin renderer, no iOS renderer).
 *
 * Props (validated): name (catalog allowlist, unknown -> fallback),
 * size (12..64, default 24), tint (#RRGGBB or theme role, default on-surface),
 * decorative (bool, default true), label (string for accessibility).
 */
final class HsIcon extends Element
{
    protected string $type = 'hs_icon';

    /** @var array<string, mixed> */
    private array $iconProps = [];

    public static function make(string $name = ''): static
    {
        $el = new self;

        if ($name !== '') {
            $el->name($name);
        }

        return $el;
    }

    public function applyAttributes(array $attrs): void
    {
        if (array_key_exists('name', $attrs)) {
            $this->name((string) $attrs['name']);
        }
        if (array_key_exists('size', $attrs)) {
            $this->size($attrs['size']);
        }
        if (array_key_exists('tint', $attrs)) {
            $this->tint((string) $attrs['tint']);
        }
        if (array_key_exists('decorative', $attrs)) {
            $this->decorative(self::toBool($attrs['decorative']));
        }
        if (array_key_exists('label', $attrs)) {
            $this->label((string) $attrs['label']);
        }
    }

    public function name(string $name): static
    {
        $this->iconProps['name'] = IconCatalog::resolve($name);

        return $this;
    }

    public function size(mixed $size): static
    {
        $this->iconProps['size'] = IconCatalog::clampSize($size);

        return $this;
    }

    public function tint(string $tint): static
    {
        $pair = IconTint::pair($tint);
        $this->iconProps['tint'] = $pair['light'];
        $this->iconProps['dark_tint'] = $pair['dark'];

        return $this;
    }

    public function decorative(bool $decorative = true): static
    {
        $this->iconProps['decorative'] = $decorative;

        return $this;
    }

    public function label(string $label): static
    {
        $this->iconProps['label'] = $label;

        return $this;
    }

    protected function resolveProps(CallbackRegistry $registry): array
    {
        // `tint()` already stored the resolved light/dark hex pair; do not
        // resolve it a second time (that collapsed dark into light).
        $pair = isset($this->iconProps['tint'])
            ? ['light' => (string) $this->iconProps['tint'], 'dark' => (string) ($this->iconProps['dark_tint'] ?? $this->iconProps['tint'])]
            : IconTint::pair(null);

        return [
            'name' => IconCatalog::resolve($this->iconProps['name'] ?? null),
            'size' => IconCatalog::clampSize($this->iconProps['size'] ?? null),
            'tint' => $pair['light'],
            'dark_tint' => $pair['dark'],
            'decorative' => (bool) ($this->iconProps['decorative'] ?? true),
            'label' => (string) ($this->iconProps['label'] ?? ''),
        ];
    }

    private static function toBool(mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        if ($value === '' || $value === null) {
            return true;
        }

        return filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }
}
