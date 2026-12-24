<?php

namespace HomeSide\NativeUi\Components\Recipes;

use HomeSide\NativeUi\Support\Icon\IconCatalog;
use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

/**
 * hs-recipe-card — media card (image or placeholder) with difficulty badge,
 * description and a meta row of icon + label pairs.
 *
 * Props: recipeId, title, imageSource, imageAlt, badgeLabel, badgeTone, body,
 *        statusLabel, statusIcon, meta ([{icon, label}])
 * Events: open-requested (string recipeId)
 */
final class RecipeCard extends NativeComponent
{
    public string $recipeId = '';

    public string $title = '';

    public string $imageSource = '';

    public string $imageAlt = '';

    public string $badgeLabel = '';

    public string $badgeTone = 'accent';

    public string $body = '';

    public string $statusLabel = '';

    public string $statusIcon = '';

    /** @var array<int, array{icon?: string, label?: string}> */
    public array $meta = [];

    public function requestOpen(): void
    {
        if ($this->recipeId === '') {
            return;
        }

        $this->emit('open-requested', $this->recipeId);
    }

    /** @return list<array{icon: string, label: string}> */
    public function normalizedMeta(): array
    {
        $out = [];

        foreach ($this->meta as $entry) {
            if (is_array($entry) && isset($entry['label']) && $entry['label'] !== '') {
                $out[] = [
                    'icon' => isset($entry['icon']) && $entry['icon'] !== '' ? IconCatalog::resolve($entry['icon']) : 'clock',
                    'label' => (string) $entry['label'],
                ];
            }
        }

        return $out;
    }

    public function render(): View
    {
        return view('homeside-ui::components.recipes.recipe-card', [
            'normalizedMeta' => $this->normalizedMeta(),
        ]);
    }
}
