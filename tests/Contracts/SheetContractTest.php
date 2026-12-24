<?php

declare(strict_types=1);

namespace HomeSide\NativeUi\Tests\Contracts;

use HomeSide\NativeUi\Components\Feedback\ConfirmDialog;
use HomeSide\NativeUi\Components\Navigation\BottomActions;
use HomeSide\NativeUi\Components\Navigation\SheetHeader;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

final class SheetContractTest extends TestCase
{
    private function root(): string
    {
        return dirname(__DIR__, 2);
    }

    public function test_confirm_dialog_is_a_content_sized_bottom_sheet(): void
    {
        $blade = (string) file_get_contents($this->root().'/resources/views/components/feedback/confirm-dialog.blade.php');

        self::assertStringContainsString('<native:bottom-sheet', $blade);
        self::assertStringContainsString('detents="fit"', $blade);
        self::assertStringNotContainsString('native:modal', $blade);
    }

    public function test_confirm_dialog_keeps_its_public_contract(): void
    {
        $reflection = new ReflectionClass(ConfirmDialog::class);
        $dialog = $reflection->newInstanceWithoutConstructor();

        foreach (['visible', 'title', 'message', 'confirmLabel', 'cancelLabel', 'destructive'] as $property) {
            self::assertTrue($reflection->hasProperty($property), $property.' prop missing');
        }

        self::assertTrue($reflection->hasMethod('confirm'));
        self::assertTrue($reflection->hasMethod('dismiss'));
        self::assertFalse($dialog->visible);
    }

    public function test_sheet_header_exposes_description_and_keeps_subtitle(): void
    {
        $reflection = new ReflectionClass(SheetHeader::class);
        $header = $reflection->newInstanceWithoutConstructor();

        self::assertTrue($reflection->hasProperty('description'));
        self::assertTrue($reflection->hasProperty('subtitle'));
        self::assertSame('', $header->description);

        $blade = (string) file_get_contents($this->root().'/resources/views/components/navigation/sheet-header.blade.php');
        self::assertStringContainsString('$description', $blade);
        self::assertStringContainsString('$subtitle', $blade);
    }

    public function test_bottom_actions_supports_the_sheet_footer_border(): void
    {
        $reflection = new ReflectionClass(BottomActions::class);
        $actions = $reflection->newInstanceWithoutConstructor();
        self::assertTrue($reflection->hasProperty('bordered'));
        self::assertFalse($actions->bordered);

        $blade = (string) file_get_contents($this->root().'/resources/views/components/navigation/bottom-actions.blade.php');
        self::assertStringContainsString('border-t border-theme-outline-variant', $blade);
    }

    public function test_sheet_pattern_doc_forbids_full_height_modals(): void
    {
        $doc = (string) file_get_contents($this->root().'/docs/components/hs-sheet.md');

        self::assertStringContainsString('detents="fit"', $doc);
        self::assertStringContainsString('hs-sheet-header', $doc);
        self::assertStringContainsString('hs-bottom-actions', $doc);
        self::assertStringContainsString('native:modal', $doc);
    }
}
