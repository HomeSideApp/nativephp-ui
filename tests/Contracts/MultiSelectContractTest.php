<?php

declare(strict_types=1);

namespace HomeSide\NativeUi\Tests\Contracts;

use HomeSide\NativeUi\Components\Forms\MultiSelect;
use HomeSide\NativeUi\Support\Components;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

final class MultiSelectContractTest extends TestCase
{
    private function root(): string
    {
        return dirname(__DIR__, 2);
    }

    private function make(array $props = []): MultiSelect
    {
        $component = (new ReflectionClass(MultiSelect::class))->newInstanceWithoutConstructor();

        foreach ($props as $key => $value) {
            $component->{$key} = $value;
        }

        return $component;
    }

    private function options(): array
    {
        return [
            ['id' => 'debit-card', 'label' => 'Tarjeta de débito'],
            ['id' => 'bizum', 'label' => 'Bizum'],
            ['id' => 'efectivo', 'label' => 'Efectivo'],
            ['id' => 'credito', 'label' => 'Tarjeta de crédito', 'extra' => 'ignored'],
            ['label' => 'sin id'],
        ];
    }

    public function test_tag_is_registered_and_documented(): void
    {
        self::assertArrayHasKey('hs-multiselect', Components::map());
        self::assertSame(MultiSelect::class, Components::map()['hs-multiselect']);
        self::assertTrue(is_file($this->root().'/docs/components/hs-multiselect.md'));
    }

    public function test_options_are_normalised_and_lose_noise(): void
    {
        $component = $this->make(['options' => $this->options()]);

        self::assertSame([
            ['id' => 'debit-card', 'label' => 'Tarjeta de débito'],
            ['id' => 'bizum', 'label' => 'Bizum'],
            ['id' => 'efectivo', 'label' => 'Efectivo'],
            ['id' => 'credito', 'label' => 'Tarjeta de crédito'],
        ], $component->normalizedOptions());
    }

    public function test_selected_chips_follow_values_order_and_skip_unknown_ids(): void
    {
        $component = $this->make([
            'options' => $this->options(),
            'values' => ['bizum', 'ghost', 'debit-card', 'bizum'],
        ]);

        self::assertSame(['bizum', 'ghost', 'debit-card'], $component->selectedIds());
        self::assertSame([
            ['id' => 'bizum', 'label' => 'Bizum'],
            ['id' => 'debit-card', 'label' => 'Tarjeta de débito'],
        ], $component->selectedChips());
    }

    public function test_summary_pluralises_one_and_many(): void
    {
        $one = $this->make(['options' => $this->options(), 'values' => ['bizum']]);
        self::assertSame('1 seleccionado', $one->summary());

        $many = $this->make(['options' => $this->options(), 'values' => ['bizum', 'efectivo']]);
        self::assertSame('2 seleccionados', $many->summary());
    }

    public function test_filtered_options_search_is_case_and_accent_insensitive(): void
    {
        $component = $this->make([
            'options' => $this->options(),
            'values' => ['bizum'],
            'search' => 'TARJETA',
        ]);

        self::assertSame([
            ['id' => 'debit-card', 'label' => 'Tarjeta de débito', 'selected' => false],
            ['id' => 'credito', 'label' => 'Tarjeta de crédito', 'selected' => false],
        ], $component->filteredOptions());

        $accent = $this->make([
            'options' => $this->options(),
            'values' => ['bizum'],
            'search' => 'credito',
        ]);
        self::assertSame([
            ['id' => 'credito', 'label' => 'Tarjeta de crédito', 'selected' => false],
        ], $accent->filteredOptions());

        $selected = $this->make([
            'options' => $this->options(),
            'values' => ['bizum'],
            'search' => 'bizu',
        ]);
        self::assertSame([
            ['id' => 'bizum', 'label' => 'Bizum', 'selected' => true],
        ], $selected->filteredOptions());
    }

    public function test_view_renders_chips_search_empty_state_and_clear_footer(): void
    {
        $blade = (string) file_get_contents($this->root().'/resources/views/components/forms/multi-select.blade.php');

        self::assertStringContainsString('hs-overlay-panel', $blade);
        self::assertStringContainsString('$searchPlaceholder', $blade);
        self::assertStringContainsString('$emptyLabel', $blade);
        self::assertStringContainsString('$summary', $blade);
        self::assertStringContainsString('$clearLabel', $blade);
        self::assertStringContainsString('@press="clear"', $blade);
        self::assertStringContainsString('@press="choose(', $blade);
        self::assertStringContainsString('@change="handleSearch"', $blade);
    }

    public function test_component_emits_the_documented_events(): void
    {
        $source = (string) file_get_contents($this->root().'/src/Components/Forms/MultiSelect.php');

        foreach (["emit('toggle-requested'", "emit('dismissed'", "emit('search-changed'", "emit('value-changed'", "emit('cleared'"] as $needle) {
            self::assertStringContainsString($needle, $source);
        }
    }
}
