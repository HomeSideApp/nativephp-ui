<?php

declare(strict_types=1);

namespace HomeSide\NativeUi\Console;

use Composer\InstalledVersions;
use HomeSide\NativeUi\Support\Components;
use HomeSide\NativeUi\Support\Theme\NativeUiTheme;
use HomeSide\NativeUi\Support\Theme\ThemeMerger;
use HomeSide\NativeUi\Support\Theme\Tokens;
use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Native\Mobile\Edge\ComponentRegistry;

/**
 * Read-only diagnosis: versions, plugin registration, components, fonts and
 * theme coverage. Never writes or overwrites configuration.
 */
final class DoctorCommand extends Command
{
    protected $signature = 'homeside-ui:doctor';

    protected $description = 'Check HomeSide UI prerequisites, assets and theme coverage without changing anything';

    public function handle(Filesystem $files): int
    {
        $rows = [];
        $failed = false;

        foreach (['nativephp/mobile', 'nativephp/mobile-ui'] as $package) {
            $version = InstalledVersions::isInstalled($package)
                ? (InstalledVersions::getPrettyVersion($package) ?? 'unknown')
                : null;
            $rows[] = [$package, $version === null ? 'FAIL' : 'ok', $version ?? 'not installed'];
            $failed = $failed || $version === null;
        }

        $providerPath = base_path('app/Providers/NativeServiceProvider.php');
        $providerSource = $files->exists($providerPath) ? $files->get($providerPath) : '';

        $mobileUiRegistered = str_contains($providerSource, 'NativeUIServiceProvider');
        $rows[] = ['mobile-ui provider', $mobileUiRegistered ? 'ok' : 'FAIL', $mobileUiRegistered ? 'registered' : 'run native:plugin:register nativephp/mobile-ui'];
        $failed = $failed || ! $mobileUiRegistered;

        $registered = $files->exists($providerPath) ? str_contains($providerSource, 'HomeSideUiServiceProvider') : false;
        $rows[] = ['homeside provider', $registered ? 'ok' : 'FAIL', $registered ? 'registered' : 'run native:plugin:register homeside/nativephp-ui'];
        $failed = $failed || ! $registered;

        foreach (Components::map() as $tag => $class) {
            $present = ComponentRegistry::has($tag) && class_exists($class);
            $rows[] = ["component {$tag}", $present ? 'ok' : 'FAIL', $present ? 'registered' : 'not registered'];
            $failed = $failed || ! $present;
        }

        $tokens = Tokens::all();
        $fontRoot = base_path('resources/fonts');
        $missingFonts = [];

        foreach ($tokens['fonts']['families'] as $family) {
            foreach ($family['files'] as $file) {
                if (! $files->exists($fontRoot.'/'.$file)) {
                    $missingFonts[] = $file;
                }
            }
        }

        $rows[] = [
            'fonts',
            $missingFonts === [] ? 'ok' : 'WARN',
            $missingFonts === [] ? 'all bundled fonts present in resources/fonts' : 'missing: '.implode(', ', $missingFonts).' (run homeside-ui:install-assets)',
        ];

        $consumer = (array) config('native-ui', []);
        $hasTheme = isset($consumer['theme']['light'], $consumer['theme']['dark']);

        if (! $hasTheme) {
            $rows[] = ['theme', 'FAIL', 'config/native-ui.php has no theme.light/theme.dark'];
            $failed = true;
        } else {
            $merge = ThemeMerger::merge($consumer, NativeUiTheme::config($tokens));
            $rows[] = [
                'theme',
                $merge['conflicts'] === [] ? 'ok' : 'WARN',
                sprintf('%d keys kept, %d missing, %d differ from tokens', count($merge['kept']), count($merge['added']), count($merge['conflicts'])),
            ];

            if ($merge['added'] !== []) {
                $rows[] = ['theme missing', 'WARN', implode(', ', array_slice($merge['added'], 0, 12))];
            }
        }

        $this->table(['Check', 'Status', 'Detail'], $rows);

        if (! $failed) {
            $this->info('HomeSide UI looks healthy.');
        } else {
            $this->error('HomeSide UI has blocking problems (see FAIL rows).');
        }

        return $failed ? self::FAILURE : self::SUCCESS;
    }
}
