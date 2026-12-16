<?php

declare(strict_types=1);

namespace HomeSide\NativeUi\Console;

use HomeSide\NativeUi\Support\Theme\Tokens;
use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;

/**
 * Copies the bundled fonts and their licences into the consumer's
 * resources/fonts directory, where nativephp/mobile-ui's copy_assets hook
 * picks them up for the Android build.
 *
 * Idempotent and non-destructive: existing files are never overwritten unless
 * --force is passed, and no configuration file is touched.
 */
final class InstallAssetsCommand extends Command
{
    protected $signature = 'homeside-ui:install-assets
                            {--force : Overwrite files that already exist in resources/fonts}';

    protected $description = 'Copy the bundled HomeSide UI fonts into resources/fonts';

    public function handle(Filesystem $files): int
    {
        $tokens = Tokens::all();
        $sourceDir = dirname(__DIR__, 2).'/resources/fonts';
        $targetRoot = base_path('resources/fonts');
        $force = (bool) $this->option('force');

        $copied = 0;
        $skipped = 0;

        $targets = [];

        foreach ($tokens['fonts']['families'] as $family) {
            foreach ($family['files'] as $file) {
                $targets[] = [$sourceDir.'/'.$file, $targetRoot.'/'.$file];
            }
        }

        foreach (glob($sourceDir.'/licenses/*.txt') ?: [] as $licence) {
            $targets[] = [$licence, $targetRoot.'/licenses/'.basename($licence)];
        }

        foreach ($targets as [$source, $target]) {
            if (! $files->exists($source)) {
                $this->warn('Missing bundled asset: '.$source);

                continue;
            }

            if ($files->exists($target) && ! $force) {
                $skipped++;

                continue;
            }

            $files->ensureDirectoryExists(dirname($target));
            $files->copy($source, $target);
            $copied++;
        }

        $this->info("Fonts installed: {$copied} copied, {$skipped} already present.");
        $this->line('Run `php artisan native:run android` to bundle them into the APK.');

        return self::SUCCESS;
    }
}
