<?php

declare(strict_types=1);

namespace HomeSide\NativeUi\Tests\Contracts;

use HomeSide\NativeUi\Components\Feedback\Skeleton;
use HomeSide\NativeUi\Components\Feedback\Spinner;
use HomeSide\NativeUi\Components\Foundation\Avatar;
use HomeSide\NativeUi\Components\Recipes\RecipeCard;
use HomeSide\NativeUi\Support\Components;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

final class KitChromeContractTest extends TestCase
{
    private function root(): string
    {
        return dirname(__DIR__, 2);
    }

    private function make(string $class, array $props = []): object
    {
        $component = (new ReflectionClass($class))->newInstanceWithoutConstructor();

        foreach ($props as $key => $value) {
            $component->{$key} = $value;
        }

        return $component;
    }

    public function test_tags_are_registered_and_documented(): void
    {
        $map = Components::map();

        foreach (['hs-avatar' => Avatar::class, 'hs-skeleton' => Skeleton::class, 'hs-spinner' => Spinner::class] as $tag => $class) {
            self::assertArrayHasKey($tag, $map);
            self::assertSame($class, $map[$tag]);
            self::assertTrue(is_file($this->root().'/docs/components/'.$tag.'.md'), $tag.' doc missing');
        }
    }

    public function test_avatar_resolves_initials_from_name(): void
    {
        self::assertSame('LG', $this->make(Avatar::class, ['name' => 'laura garcía'])->resolvedInitials());
        self::assertSame('Á', $this->make(Avatar::class, ['name' => 'Ánimo'])->resolvedInitials());
        self::assertSame('ÉP', $this->make(Avatar::class, ['initials' => 'ép'])->resolvedInitials());
        self::assertSame('', $this->make(Avatar::class)->resolvedInitials());
    }

    public function test_avatar_sizes_map_to_design_dimensions(): void
    {
        self::assertSame(32, $this->make(Avatar::class, ['size' => 'sm'])->pixels());
        self::assertSame(40, $this->make(Avatar::class, ['size' => 'md'])->pixels());
        self::assertSame(48, $this->make(Avatar::class, ['size' => 'lg'])->pixels());
        self::assertSame('md', $this->make(Avatar::class, ['size' => 'huge'])->normalizedSize());
        self::assertSame('w-12 h-12', $this->make(Avatar::class, ['size' => 'lg'])->sizeClass());
    }

    public function test_avatar_view_only_draws_the_image_when_src_is_present(): void
    {
        $blade = (string) file_get_contents($this->root().'/resources/views/components/foundation/avatar.blade.php');

        self::assertStringContainsString("@if (\$src !== '')", $blade);
        self::assertStringContainsString('native:image', $blade);
        self::assertStringContainsString('$fallback', $blade);
    }

    public function test_skeleton_defaults_and_variant_normalisation(): void
    {
        $line = $this->make(Skeleton::class);
        self::assertSame('line', $line->normalizedVariant());
        self::assertSame('w-full', $line->resolvedWidthClass());
        self::assertSame(1, $line->barCount());

        self::assertSame('circle', $this->make(Skeleton::class, ['variant' => 'circle'])->normalizedVariant());
        self::assertSame('w-10 h-10', $this->make(Skeleton::class, ['variant' => 'circle'])->resolvedWidthClass());
        self::assertSame('line', $this->make(Skeleton::class, ['variant' => 'bogus'])->normalizedVariant());
        self::assertSame(3, $this->make(Skeleton::class, ['lines' => 3])->barCount());
        self::assertSame(1, $this->make(Skeleton::class, ['variant' => 'block', 'lines' => 4])->barCount());
        self::assertSame('w-1/3', $this->make(Skeleton::class, ['widthClass' => 'w-1/3'])->resolvedWidthClass());
    }

    public function test_spinner_exposes_label_and_tone(): void
    {
        $spinner = $this->make(Spinner::class);
        self::assertSame('Cargando', $spinner->label);
        self::assertSame('md', $spinner->normalizedSize());
        self::assertSame('default', $spinner->normalizedTone());
        self::assertSame('sm', $this->make(Spinner::class, ['size' => 'sm'])->normalizedSize());
        self::assertSame('primary', $this->make(Spinner::class, ['tone' => 'primary'])->normalizedTone());

        $blade = (string) file_get_contents($this->root().'/resources/views/components/feedback/spinner.blade.php');
        self::assertStringContainsString('native:activity-indicator', $blade);
    }

    public function test_recipe_card_supports_the_share_status_row(): void
    {
        $reflection = new ReflectionClass(RecipeCard::class);
        $card = $reflection->newInstanceWithoutConstructor();
        self::assertSame('', $card->statusLabel);
        self::assertSame('', $card->statusIcon);

        $blade = (string) file_get_contents($this->root().'/resources/views/components/recipes/recipe-card.blade.php');
        self::assertStringContainsString('$statusLabel', $blade);
        self::assertStringContainsString('$statusIcon', $blade);
    }
}
