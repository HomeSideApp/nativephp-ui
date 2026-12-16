# Testing

## Package (PHPUnit 12, no Laravel required)

```bash
cd <package> && composer install
php vendor/bin/phpunit        # unit + contracts: tokens, contrast, theme merge, icon catalog,
                              # static rules (no App\\*, no WebView, no remote resources), manifest
php vendor/bin/pint --test
```

## Gallery app (Laravel 13 + NativePHP 4.9): EDGE tree tests

```bash
cd examples/gallery
composer install
php artisan test              # Native::test() tree assertions for every component/screen
php artisan homeside-ui:doctor
php artisan native:plugin:validate
```

Note: the gallery consumes the package through a local `vcs` repository clone, so after changing
the package commit it and run `composer update homeside/nativephp-ui` before re-running tests or
rebuilding.

## Android (real device or emulator, mandatory for the components)

Validation runs on the AVD `homeside` (Android 15 / API 35, `sdk_gphone64_x86_64`, headless Docker
emulator with `/dev/kvm`); no physical device was available for this release, so results are
emulator-only.

```bash
# in the consuming app (or examples/gallery) inside the dev container with adb access
php -d memory_limit=-1 artisan native:run android --no-tty     # build + install + launch
adb shell uiautomator dump /sdcard/window.xml && adb pull /sdcard/window.xml
adb exec-out screencap -p > artifacts/gallery.png
adb logcat -d > artifacts/logcat.txt
```

Captures of every validated screen/component live in `docs/captures/` and are referenced from
`docs/compatibility.md` and `docs/components/*.md`.

## What is not automated

- iOS: no builds or tests in this release (no Apple tooling available).
- Visual pixel-diff goldens: comparisons against the reference HTML captures were manual
  (side-by-side measurements, documented in `docs/compatibility.md`); no automated golden runner
  yet.
- Performance benchmarks (100/500/1000 item lists, p50/p95, PSS): pending UI-006.
