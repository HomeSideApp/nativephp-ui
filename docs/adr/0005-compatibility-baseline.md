# ADR-005 — Compatibility before building

## Context

The plan fixed ranges for `homeside-mobile` (`php ^8.5`, `laravel ^13.17`, `nativephp/mobile ^4.9`,
`nativephp/mobile-ui ^0.11`). Ranges are not installed versions, and documentation may differ
from the lockfile.

## Decision

1. The baseline is the **installed** set verified in `docs/inventory.md` §2:
   PHP 8.5.4 (host), `laravel/framework v13.43.0`, `nativephp/mobile 4.9.0`, `nativephp/mobile-ui 0.11.0`.
   The package composer constraints mirror the consumer's ranges: `php ^8.5`,
   `nativephp/mobile ^4.9`, `nativephp/mobile-ui ^0.11`, `illuminate/support ^13.0`,
   `illuminate/view ^13.0`.
2. Where documentation and source disagree, the source of the installed version wins. Every API
   used by the package is cited with a file:line in `docs/inventory.md`.
3. Verification commands and facts that constrain the build:
   - `native:plugin:validate` requires both `android.min_version` and `ios.min_version`,
     even for an Android-only plugin.
   - A manifest component requires at least one renderer; `android_renderer` alone is valid.
   - The Android compiler copies only `resources/android/src` (or flat `resources/android`)
     Kotlin files; missing `resources/ios` or `resources/js` does not break Android.
   - Fonts reach the APK through the manifest `assets` hook or a `copy_assets` hook command
     (mobile-ui uses `nativephp:native-ui:copy-fonts`); a file inside `vendor/` is not packaged
     automatically.
   - `vendor:publish --tag=nativephp-plugins-provider --force` wipes registered plugins.
4. No dependency upgrade and no silent compatibility widening. Testing another version range
   requires an explicit matrix column with its own evidence.
5. Android validation runs in the existing Docker toolchain (`homeside-mobile-dev:latest`,
   `homeside-mobile-emulator:latest`, AVD `homeside`, API 35, `/dev/kvm`). The host has no JDK,
   no Android SDK and no `adb`.
6. iOS tooling is neither installed nor required. Its state is recorded as pending.

## Consequences

- A version bump of `nativephp/mobile` or `nativephp/mobile-ui` re-runs the API audit and the full
  Android rebuild gate.
- Physical-device numbers are not claimed until a device is available.
