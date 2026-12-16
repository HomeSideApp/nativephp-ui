# Theming

`design/tokens.json` is the single source of truth. Everything else is derived from it or tested
against it.

## Token sources and derivations

| Consumer | Derivation | Command |
| --- | --- | --- |
| `config/homeside-ui.php` (package) | `Support\Theme\NativeUiTheme::config()` output; a unit test keeps them identical | `phpunit` |
| Consumer `config/native-ui.php` | same `theme` + `fonts` shape nativephp/mobile-ui reads | proposal via `Support\Theme\ThemeMerger` |
| Gallery | `examples/gallery/config/native-ui.php`, identical to the export | `phpunit` |
| Fonts in the APK | `homeside-ui:install-assets` → `resources/fonts/` → mobile-ui `copy_assets` hook → `app/src/main/assets/fonts/` | `native:run android` |

## Merging into a consumer theme

`ThemeMerger::merge($consumer, NativeUiTheme::config())` is deterministic and non-destructive:

- a value already present in the consumer file always wins and is never rewritten;
- only missing keys are added;
- `null` counts as missing;
- the result reports `added`, `kept` and `conflicts` so a human can review a diff.

Nothing in the package writes `config/native-ui.php`. Publishing the package config only uses
the `homeside-ui-config` tag, which writes `config/homeside-ui.php`, never `native-ui.php`.

## Colour roles

Light and dark expose the exact same roles. Added on top of DESIGN.md, measured by
`tests/Unit/ContrastTest.php`:

| Role | Light | Dark | Why |
| --- | --- | --- | --- |
| `warning` / `on-warning` | `#E5E3DF` / `#654A00` | `#164641` / `#F4F1E8` | aligned with the reference captures (light = warning #7B7460 at 20% over white; dark = secondary surface); ratios 6.47:1 and 9.36:1 |
| `info` / `on-info` | `#E9F2FF` / `#184E88` | `#1B3A5C` / `#F4F1E8` | dark pair was missing everywhere |
| `destructive-text` | `#B42318` | `#F98F87` | `destructive` dark (`#EF6A60`) is only 4.04:1 as text on `surface`; `#F98F87` is 5.45:1 |

Notes:

- `on-surface-variant` light stays `#4F5D66` (5.70:1 over `#E6ECEF`). DESIGN.md's `#5B6770`
  measures 4.86:1 over `#E6ECEF` and 5.80:1 over white, so it also reaches AA; the consumer
  theme comment claiming 4.33:1 is incorrect. The package keeps the consumer value so both
  themes stay identical.
- Dark border: `outline` = `#2B5A57` (DESIGN.md `border-dark`), `outline-variant` = `#234C49`
  (`input-dark`). Components use `border-theme-outline-variant` for card borders and
  `border-theme-outline` for outlined/selected emphasis.
- `destructive` stays the fill colour in both modes; destructive *text* uses
  `text-theme-destructive-text`.

## Radii and spacing

| Token | dp/pt | EDGE class |
| --- | --- | --- |
| xs | 4 | `rounded` (bare) or `rounded-sm` (config radius-sm = 4) |
| sm | 6 | `rounded-[6]` |
| md | 8 | `rounded-md` |
| lg | 12 | `rounded-lg` |
| xl | 16 | `rounded-[16]` |
| 2xl | 24 | `rounded-[24]` |
| full | 9999 | `rounded-full` |

`mobile-ui` only ships `radius-sm/md/lg/full` as theme tokens, so 6/16/24 use EDGE arbitrary
values (`TailwindParser::parseArbitrary` supports `rounded-[N]`), never an assumed Tailwind
scale. Spacing steps are 4, 8, 12, 16, 20, 24, 32, 40, 48, 64.

## Typography

Families and weights bundled under `resources/fonts` (SIL OFL 1.1, licences in
`resources/fonts/licenses`):

- Nunito Sans 400/600/700/800 — display 32 (compact) / 48 (expanded), headline 24/28, title 20
- Inter 400/500/600/700 — body 14/16, label 14 semibold, caption 12
- JetBrains Mono 400/500 — code 13

Blade usage: `<native:text font="nunitosans-extrabold" …>`. Font aliases are exported in the
`fonts` map (`inter`, `inter-medium`, `inter-semibold`, `inter-bold`, `nunitosans`,
`nunitosans-semibold`, `nunitosans-bold`, `nunitosans-extrabold`, `jetbrainsmono`,
`jetbrainsmono-medium`, `default` = `Inter-Regular`).

System font scaling stays enabled (no fixed font-size lock). Motion respects the OS
reduce-motion setting; hover is never required on mobile.

## Category colours (application data)

`Support\Color\CategoryColor::resolve($hex, $theme)` validates `#rrggbb` and returns
`tint` (14 % mix over surface), `border` (45 % mix, or `outline` when it collapses into the
surface) and a `text` colour measured to reach AA over the tint. Invalid or missing values fall
back to `surface-variant` / `outline-variant` / `on-surface-variant` and report
`fallback: true`. No category name is hardcoded.

## Fonts inside the APK

`homeside-ui:install-assets` copies the bundled fonts and licences into the consumer's
`resources/fonts` (skipping existing files unless `--force`). mobile-ui's `copy_assets` hook
(`nativephp:native-ui:copy-fonts`) then copies `resources/fonts/*.ttf` into
`nativephp/android/app/src/main/assets/fonts/`. The gallery build verifies the files are inside
the APK.

## Diagnostics

`php artisan homeside-ui:doctor` prints versions, plugin registration, registered components,
font presence and a theme diff summary (`kept` / `missing` / `differ`). It never writes.

## Gallery theme override (light / dark / system)

mobile-ui 0.11.0 has no mode setter: every renderer picks the active tokens with
`isSystemInDarkTheme()` (Kotlin) and PHP resolves `*-theme-*` classes into a light hex plus a
dark companion the native layer selects at draw time. The gallery's `Theme: System → Light →
Dark` button (root screen) therefore forces a mode by pushing the desired palette into **both**
slots:

- Light: `light = light`, `dark = light`
- Dark: `light = dark`, `dark = dark`
- System: original pair

Implementation: `examples/gallery/app/Support/ThemeMode.php` (`Theme::merge` +
`TailwindParser::clearCache()`). The cache clear is required: `TailwindParser` caches parsed
class strings keyed only by the class string, so a cached `bg-theme-*` kept the previous hex
after the palette swap (found on device, pinned by `tests/Feature/ThemeModeTest.php`).

Limits: gallery-only demo helper, not a package feature; the mode resets to `System` when the
PHP runtime cold-starts. iOS untested.
