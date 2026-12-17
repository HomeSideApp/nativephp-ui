<?php

declare(strict_types=1);

namespace HomeSide\NativeUi\Tests\Contracts;

use HomeSide\NativeUi\Components\Forms\SearchBar;
use PHPUnit\Framework\TestCase;

final class SearchBarCompactContractTest extends TestCase
{
    public function test_compact_defaults_false_and_is_opt_in(): void
    {
        $props = get_class_vars(SearchBar::class);

        self::assertFalse($props['compact']);

        $blade = (string) file_get_contents(dirname(__DIR__, 2).'/resources/views/components/forms/search-bar.blade.php');

        self::assertStringContainsString('@if ($compact)', $blade);
        self::assertStringContainsString('bare-text-input', $blade);
        self::assertStringContainsString('outlined-text-input', $blade);
    }
}
