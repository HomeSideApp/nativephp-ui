<?php

declare(strict_types=1);

namespace HomeSide\NativeUi\Tests\Unit;

use HomeSide\NativeUi\Support\Theme\ThemeMerger;
use PHPUnit\Framework\TestCase;

final class ThemeMergerTest extends TestCase
{
    public function test_consumer_values_always_win(): void
    {
        $existing = ['theme' => ['light' => ['primary' => '#000000']]];
        $defaults = ['theme' => ['light' => ['primary' => '#1E6B63', 'accent' => '#D9E8B6']]];

        $result = ThemeMerger::merge($existing, $defaults);

        self::assertSame('#000000', $result['merged']['theme']['light']['primary']);
        self::assertSame('#D9E8B6', $result['merged']['theme']['light']['accent']);
        self::assertSame(['theme.light.accent'], $result['added']);
        self::assertSame(['theme.light.primary'], $result['kept']);
        self::assertSame(['theme.light.primary'], $result['conflicts']);
    }

    public function test_it_reports_when_there_is_nothing_to_add(): void
    {
        $defaults = ['theme' => ['light' => ['primary' => '#1E6B63']]];

        $result = ThemeMerger::merge($defaults, $defaults);

        self::assertSame([], $result['added']);
        self::assertSame(['theme.light.primary'], $result['kept']);
        self::assertSame([], $result['conflicts']);
        self::assertSame($defaults, $result['merged']);
    }

    public function test_null_is_treated_as_missing_and_never_overwrites(): void
    {
        $existing = ['theme' => ['light' => ['primary' => null, 'surface' => '#FFFFFF']]];
        $defaults = ['theme' => ['light' => ['primary' => '#1E6B63', 'surface' => '#FFFFFF']]];

        $result = ThemeMerger::merge($existing, $defaults);

        self::assertSame('#1E6B63', $result['merged']['theme']['light']['primary']);
        self::assertSame('#FFFFFF', $result['merged']['theme']['light']['surface']);
        self::assertSame(['theme.light.primary'], $result['added']);
        self::assertSame([], $result['conflicts']);
    }

    public function test_merge_is_deterministic_and_does_not_mutate_inputs(): void
    {
        $existing = ['b' => 1, 'theme' => ['light' => ['z' => '#111111', 'a' => '#222222']]];
        $defaults = ['a' => 9, 'b' => 1, 'theme' => ['light' => ['m' => '#333333', 'a' => '#222222']]];

        $before = [$existing, $defaults];
        $first = ThemeMerger::merge($existing, $defaults);
        $second = ThemeMerger::merge($existing, $defaults);

        self::assertSame($first, $second);
        self::assertSame($before, [$existing, $defaults]);
        self::assertSame(['b', 'theme', 'a'], array_keys($first['merged']), 'existing keys keep their order; new keys are appended');
        self::assertSame(['a', 'theme.light.m'], $first['added']);
    }
}
