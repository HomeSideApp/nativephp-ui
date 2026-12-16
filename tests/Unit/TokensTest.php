<?php

declare(strict_types=1);

namespace HomeSide\NativeUi\Tests\Unit;

use HomeSide\NativeUi\Support\Color\Contrast;
use HomeSide\NativeUi\Support\Theme\NativeUiTheme;
use HomeSide\NativeUi\Support\Theme\Tokens;
use PHPUnit\Framework\TestCase;

final class TokensTest extends TestCase
{
    /** @var array<string, mixed> */
    private array $tokens;

    protected function setUp(): void
    {
        $this->tokens = Tokens::load(dirname(__DIR__, 2).'/design/tokens.json');
    }

    public function test_light_and_dark_define_the_same_roles_and_valid_hexes(): void
    {
        $light = $this->tokens['color']['light'];
        $dark = $this->tokens['color']['dark'];

        $lightKeys = array_keys($light);
        $darkKeys = array_keys($dark);
        sort($lightKeys);
        sort($darkKeys);

        self::assertSame($lightKeys, $darkKeys, 'light and dark must expose the same semantic roles');

        foreach (['light', 'dark'] as $mode) {
            foreach ($this->tokens['color'][$mode] as $role => $value) {
                self::assertTrue(Contrast::isValidHex($value), "{$mode}.{$role} must be #rrggbb");
            }
        }
    }

    public function test_dark_mode_defines_warning_and_info_pairs(): void
    {
        foreach (['light', 'dark'] as $mode) {
            foreach (['warning', 'on-warning', 'info', 'on-info', 'success', 'on-success', 'destructive-text'] as $role) {
                self::assertArrayHasKey($role, $this->tokens['color'][$mode], "{$mode}.{$role} missing");
            }
        }
    }

    public function test_scale_tokens_match_the_agreed_values(): void
    {
        self::assertSame(
            ['xs' => 4, 'sm' => 6, 'md' => 8, 'lg' => 12, 'xl' => 16, '2xl' => 24, 'full' => 9999],
            $this->tokens['radius']
        );
        self::assertSame([4, 8, 12, 16, 20, 24, 32, 40, 48, 64], array_slice(array_values($this->tokens['spacing']), 0, 10));

        self::assertSame(
            ['radius-sm' => 4, 'radius-md' => 8, 'radius-lg' => 12, 'radius-full' => 9999],
            array_map(fn (string $key): int => $this->tokens['radius'][$key], $this->tokens['nativeUi']['radiusTokens'])
        );
        self::assertSame(
            ['font-sm' => 14, 'font-md' => 16, 'font-lg' => 20, 'font-xl' => 24],
            $this->tokens['nativeUi']['fontScaleTokens']
        );
    }

    public function test_typography_scales_use_defined_families(): void
    {
        $families = $this->tokens['fonts']['families'];

        foreach ($this->tokens['typography'] as $styleName => $style) {
            self::assertArrayHasKey($style['fontFamily'], $families, "typography.{$styleName} family is undefined");
            self::assertContains($style['fontWeight'], array_map('intval', array_keys($families[$style['fontFamily']]['files'])));
        }
    }

    public function test_every_declared_font_file_and_licence_is_bundled(): void
    {
        $root = dirname(__DIR__, 2);

        foreach ($this->tokens['fonts']['families'] as $familyName => $family) {
            foreach ($family['files'] as $file) {
                $path = $root.'/resources/fonts/'.$file;
                self::assertFileExists($path, "{$familyName} font missing");
                self::assertGreaterThan(1000, filesize($path), "{$familyName} font looks empty");
            }

            self::assertFileExists($root.'/'.$family['licenseFile'], "{$familyName} licence missing");
        }
    }

    public function test_package_config_mirrors_the_exported_theme(): void
    {
        $config = require dirname(__DIR__, 2).'/config/homeside-ui.php';
        $exported = NativeUiTheme::config($this->tokens);

        self::assertSame($exported['theme'], $config['theme']);
        self::assertSame($exported['fonts'], $config['fonts']);
    }

    public function test_gallery_theme_config_matches_the_tokens(): void
    {
        $exported = NativeUiTheme::config($this->tokens);
        $gallery = require dirname(__DIR__, 2).'/examples/gallery/config/native-ui.php';

        self::assertSame($exported['theme'], $gallery['theme']);
        self::assertSame($exported['fonts'], $gallery['fonts']);
    }
}
