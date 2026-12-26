# UI-001 — Design and SDK inventory

Evidence gathered read-only before writing any component. Nothing here is assumed: every SDK
claim was read from the installed sources and every design value from the reference HTML.

## 1. Visual references

Source: `/home/developer/movil-app-branding` — 34 Stitch exports, each `<slug>/code.html`.

- 19 light designs, 15 `*_oscuro` designs.
- Four designs have **no** dark variant: `dashboard_m_vil`, `dashboard_vac_o_m_vil`,
  `mis_listas_m_vil`, `editar_producto_compra`. Dark mode for them is still required and is
  derived from the shared tokens, not from per-screen CSS.
- Each HTML is a Tailwind-CDN prototype that loads the web fonts from
  `fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;600;700;800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap`.
  Neither the CDN nor the font link is a runtime dependency of this package (ADR-004).
- No arbitrary `bg-[#...]`/`text-[#...]`/`border-[#...]` classes appear in the references: all
  colour comes from named utilities, so tokens are extractable without per-screen exceptions.
- Radius utilities actually used, by frequency: `rounded-md` (1099), `rounded-full` (261),
  `rounded-lg` (191), `rounded-sm` (83), `rounded-xs` (69). Spacing utilities: `gap-1..5`,
  `p-3`, `p-4`.

### 1.1 Colours observed (hex frequency, light files / dark files)

| hex | light | dark | semantic role |
| --- | --- | --- | --- |
| `#F4F1E8` | 121 | 96 | secondary / on-background (dark) |
| `#FFFFFF` | 104 | 75 | surface (light) / on-primary (light) |
| `#1E6B63` | 92 | 61 | primary (light) |
| `#E6ECEF` | 76 | 60 | surface-variant / outline-variant (light) |
| `#D9E8B6` | 64 | 49 | accent (light) / on-accent (dark) |
| `#153C3A` | 57 | 45 | on-surface / on-background (light) |
| `#7CCBA2` | 57 | 49 | primary (dark) |
| `#0B2F2F` | 57 | 45 | background (dark) / on-primary (dark) |
| `#5B6770` | 38 | 30 | muted-foreground (DESIGN.md) |
| `#2FA090` | 38 | 30 | brand-seaglass / ring |
| `#103B39` | 38 | 30 | surface (dark) |
| `#2B5A57` | 38 | 30 | border-dark / outline (dark), ring of dark border |
| `#185851` | 26 | 15 | primary-hover |
| `#124A45` | 19 | 15 | primary-active |
| `#B42318` | 19 | 15 | destructive (light) |
| `#7B7460` | 19 | 15 | warning (DESIGN.md) |
| `#654A00` | 19 | 15 | warning-foreground |
| `#71757B` | 19 | 15 | info (DESIGN.md) |
| `#184E88` | 19 | 15 | info-foreground |
| `#164641` | 19 | 15 | secondary (dark) |
| `#173F3D` | 19 | 15 | surface-variant (dark) |
| `#B8C9C6` | 19 | 15 | on-surface-variant (dark) |
| `#1E574F` | 19 | 15 | accent (dark) |
| `#C4D3CE` | 0 | 16 | dark-only neutral, **not** in DESIGN.md yet |

### 1.2 Token deltas to resolve (carried into UI-003)

1. `muted-foreground`: DESIGN.md and the HTML use `#5B6770` (≈4.33:1 over `#E6ECEF`, below AA).
   `homeside-mobile/config/native-ui.php:11-15` deliberately keeps `#4F5D66`. **Decision: keep
   `#4F5D66`** and record it as the accessible override.
2. Dark border: HTML uses `#2B5A57`, while the current mobile theme also ships
   `outline-variant: #234C49`. Both exist in DESIGN.md (`border-dark` vs `input-dark`). The
   package keeps both roles and documents which one components use (`outline` for borders,
   `outline-variant` for dividers/inner separators); final call rests on the visual review gate.
3. `warning`/`info`: `homeside-mobile/config/native-ui.php:50-53` defines them **only for light**
   (`#FFF2C7`/`#654A00`, `#E9F2FF`/`#184E88`), while DESIGN.md also names `#7B7460`/`#71757B`
   as the text-level warning/info colours. Dark pairs are missing. UI-003 must define the dark
   pairs, document them and prove WCAG AA for surface/text in both modes before use.
   `success`/`on-success` already exist in both modes.
4. `#C4D3CE` only appears in dark files; it is not a DESIGN.md token today. Do not promote it
   to a token without measuring contrast; map it to `on-surface-variant` (`#B8C9C6`) unless the
   visual review asks otherwise.

### 1.3 Icon set — 105 Lucide names

The alerts/notifications and UI-kit v2 designs (UI-015) introduced 7 more Lucide names
(`alert-triangle, bell, calendar, filter, minus, plus-circle, shopping-cart`), `phone` was added for
the contacts work, and the inventory/storage kit added 13 more (`archive, arrow-right-left, boxes,
file-text, history, layers, map-pin, package, printer, qr-code, scan-line, tag, undo-2`), so the
closed catalog has **105** names (all lucide-static 1.92.0).

`alert-circle, alert-triangle, apple, archive, arrow-down-left, arrow-left, arrow-right,
arrow-right-left, arrow-up-down, beef, bell, book-open, boxes, braces, brain, building-2, calendar,
camera, carrot, check, check-circle-2, chef-hat, chevron-down, chevron-left, chevron-right, clock,
cloud, coffee, cookie, copy, cpu, croissant, egg, eye, file-text, filter, fish, flame, globe,
heart-pulse, help-circle, history, home, image, image-plus, laptop, layers, layout-dashboard,
layout-grid, link, list, lock, log-out, mail, map-pin, milk, minus, monitor, moon, mountain,
package, paperclip, pencil, phone, play, plug-zap, plus, plus-circle, printer, qr-code, receipt,
refresh-cw, repeat, rotate-ccw, scan-line, search, send, server, settings, shield, shield-check,
shopping-basket, shopping-cart, sliders-horizontal, sparkles, spray-can, sun, tag, tent-tree,
timer, train-front, trash-2, trees, undo-2, user, user-minus, user-plus, users, utensils, wallet,
wheat, wrench, x, zap, zoom-in`.

### 1.4 Screen → component mapping

Adopted verbatim from the implementation plan (§8). Screens without a dark variant are listed in
§1, and no legacy screen (login, server setup, OCR, AI import/generation, updater, household
selector) may be dropped because it does not appear in the references.

## 2. Installed SDK (verified, not assumed)

`homeside-mobile/composer.lock`: `nativephp/mobile 4.9.0`, `nativephp/mobile-ui 0.11.0`,
`laravel/framework v13.43.0`, PHP `^8.5` (host PHP 8.5.4, Composer 2.9.5).

### 2.1 Plugin authoring (nativephp/mobile 4.9.0)

| Command | Source | Notes |
| --- | --- | --- |
| `native:plugin:create` | `mobile/src/Commands/PluginCreateCommand.php:17` | options `--namespace/--path/--force/--with-boost`; interactive type pick `system` vs `ui` (`:76`). UI type scaffolds `src/Elements`, `src/Components`, `resources/android`, `resources/ios`, `tests` (`:220`) and a manifest component entry `{type, element, blade, android_renderer, ios_renderer, self_closing, element_events}` (`:1230-1237`); generates `resources/android/{Ns}Renderer.kt` (`:1408`) and `resources/ios/{Ns}Renderer.swift` (`:1432`). |
| `native:plugin:validate` | `PluginValidateCommand.php:14` | errors on invalid/missing `composer.json` (`:123`), wrong composer `type` (`:139`), missing `nativephp.json` (`:159`), any `PluginManifest` exception, missing `android.min_version` (`:187`) **and** missing `ios.min_version` (`:193`), missing `src/` (`:214`), empty hook command (`:356`), missing asset source (`:413`). Valid hook names: `pre_compile, post_compile, copy_assets, post_build` (`:349`). |
| `native:plugin:register` | `PluginRegisterCommand.php:15` | splices the provider into `NativeServiceProvider::plugins()` (`:159`), conflict-checks namespace / bridge name / component type (`:259-286`). |
| `native:plugin:list` | `PluginListCommand.php:11` | table/JSON of registered plugins (`--json` shape `:126`). |

### 2.2 Manifest schema (`mobile/src/Plugins/PluginManifest.php`)

- Keys read in the constructor (`:45-56`): `namespace` (required, `:222`), `platforms`
  (default `['android','ios']`, `:70-97`), `bridge_functions`, `components`, `android`, `ios`,
  `assets`, `events`, `hooks`, `secrets`; legacy `permissions/dependencies/manifest` are
  normalised (`:114-157`).
- Component entry validation (`:249-290`): requires `type`, `element`, `blade` and **at least one**
  renderer — `android_renderer` **or** `ios_renderer` (`:266-272`); `element_events` entries must
  match `/^[a-zA-Z][a-zA-Z0-9_-]*$/` (`:276-287`). **An Android-only component (no
  `ios_renderer`) is accepted by the manifest parser.**
- `platforms` is the only platform gate: `Plugin::supportsPlatform()` (`Plugins/Plugin.php:32-35`),
  used by both compilers.
- `self_closing` is written by the scaffolder but has **no consumer** in `mobile/src` (not found);
  do not rely on it for behaviour.
- `native:plugin:validate` still demands `ios.min_version` even for an Android-only plugin, so the
  manifest must carry it (a version floor, not a renderer claim).

### 2.3 Android plugin compiler (`Plugins/Compilers/AndroidPluginCompiler.php`)

- Copies **only Kotlin**: `Plugin::getAndroidSourcePath()` = `resources/android/src` if present,
  else flat `resources/android` (`Plugin.php:241-251`); each `.kt` lands in
  `android/app/src/nativephp/kotlin/<package path>/<file>` (`:62`, `:690-705`).
- Generates `NativeRendererRegistry.register("<type>","<plugin>", NodeRenderer{ node, modifier ->
  X.Render(node, modifier) })` registration files (`:935`, `:983`).
- Assets: `PluginHookRunner::copyManifestAssets()` (`:161-224`) copies manifest
  `assets.{android,ios}`; mobile-ui ships fonts through `hooks.copy_assets` →
  `nativephp:native-ui:copy-fonts` (`mobile-ui/nativephp.json:582`) implemented by
  `mobile-ui/src/Console/CopyFontsCommand.php:26,54-64` (`resources/fonts/*.ttf|otf|ttc` →
  `app/src/main/assets/fonts/`).
- Missing `resources/ios` or `resources/js` does not break the Android build; missing
  `resources/android` means no Kotlin is copied at all (`Plugin.php:265`).

### 2.4 Level A — EDGE composite components

- `Edge/NativeComponent.php:58`; `render(): Element|View` (`:256`), `emit(string $event, mixed ...$args)`
  (`:5346`) bubbles to tag-level `@event` bindings and `#[On]` ancestors (`:5330-5350`),
  no `stopPropagation`.
- Lifecycle hooks: `mount, boot, booted, exception, hydrate*, dehydrate*, updating*, updated*,
  rendering, rendered` (`Edge/ComponentMethodInvoker.php:195-207`); `unmount/onResume/stop/onBackPressed`
  (`:3209,3250,3255,3265`). Typed public properties are hydrated (`:3107`).
- `Edge/ComponentRegistry.php`: `register(name, class)` (`:35-43`), bulk `components([...])`
  (`:54`), kebab tags normalised (`:90`), app `app/NativeComponents` auto-discovered (`:17-22`).
- Nested tags: `<native:tag :prop=... key=... @event="method()">` → `NativeElementCollector`
  (`:371-379`, `:4894`) resolved through `ComponentRegistry`; identity by `key` or tag-occurrence
  index (`:4903-4912`).
- **Slots are rejected**: `ComponentSlotNotSupportedException` (`:384-392`). Nested children are
  passed as component tags, never as arbitrary slot content.
- Arbitrary classes go through `TailwindParser::parse` (`Edge/Element.php:397`); unsupported
  classes are dropped with `Log::warning` (`TailwindParser.php:531`).

### 2.5 Level B — native elements

- `Edge/Element.php:9` (`class/width/height/fill/padding/margin/gap/flex*/align*/justify*/…`
  `:234-640`; gestures `onPress/onTap/onLongPress/onDoubleTap/onPressDown/onPressUp/onSwipeDelete`
  `:649-708`; `setProp()` `:734`). `Edge/Components/Native/NativeBladeComponent.php:17` (abstract
  `elementType()` `:22`, `withAttributes()` `:34-52`).
- There is **no PHP-side `NativeUINode` class**; `node` is the Kotlin/Swift renderer parameter
  (generated stub `PluginCreateCommand.php:1385`).
- `Edge/CallbackRegistry.php`: content-addressed callback ids (`:37`), `register` (`:65`),
  `resolve` (`:129`), `parse` (`:208`); the runloop resolves the native event's `callback_id`
  through the registry (`NativeComponent.php:5515-5578`).

### 2.6 mobile-ui 0.11.0 surface

- Component tags (types → `<native:{kebab}>`) include: `text, image, column, row, stack,
  scroll_view, lazy_grid, gesture_area, refreshable, pressable, canvas, spacer, divider, rect,
  circle, line, top_bar, top_bar_action, bottom_nav(+item), side_nav(+item/group/header),
  horizontal_divider, list, virtual_list, lazy_stack, modal, popover, button, progress_bar,
  activity_indicator, icon, outlined/bare/filled_text_input, toggle, checkbox, slider, select,
  date_picker, emoji_picker, radio_group, radio, badge, chip, list_item, list_section,
  list_placeholder, sticky_header, tab_row, tab, bottom_sheet, button_group, pager(+header/overlay),
  carousel, native_drawer, floating_overlay, webview, accordion(+content/header),
  background_layer, sheet_pane` (`mobile-ui/nativephp.json:9-537`).
- `pressable` only exposes `:menu`/`:context-menu` props (`Pressable.php:66-91`); visual state is
  driven by classes and `@press`/`@longPress` handlers.
- Theme tokens parsed by `TailwindParser`: `bg-theme-*`, `text-theme-*`, `border-theme-*`
  (`:843-845`), generic `bg-/text-/border-/rounded-/font-/shadow-/glow-/blur-/opacity-/gap-*/p*/m*/w/h/
  min-max/inset-/items-/justify-/self-/from|via|to-/glass` (`:797-949`), variants `ios:`,
  `android:`, `dark:` (`:644-656`). Unknown classes are dropped with a warning (`:531`).
- Config shape (`config/native-ui.php`): `theme.light` / `theme.dark` open-ended colour maps
  (`mobile-ui/config/native-ui.php:48-97`), `radius-sm/md/lg/full` (`:135-138`),
  `font-sm/md/lg/xl` (`:142-145`), plus top-level `fonts.default` (`:176`). The consumer's
  `homeside-mobile/config/native-ui.php` matches that shape and adds `outline-variant`,
  `success/on-success`, `warning/on-warning`, `info/on-info`.
- Built-in `native:icon` resolves names through `mobile/src/Icon/IconResolver.php:35-60` against
  generated `AndroidSymbol`/`IosSymbol` enums built from `mobile-ui/resources/icons/material-icons.json`
  (2122 Material ligature names) and `sf-symbols.json`.
  **Coverage audit**: only **28 of the 84** Lucide names exist by exact name in the Material set
  (`arrow-left, arrow-right, camera, check, chevron-left, chevron-right, cloud, coffee, cookie,
  egg, home, image, laptop, link, list, lock, mail, monitor, receipt, repeat, search, send,
  settings, shield, shopping-basket, timer, wallet, zoom-in`) and several of those are a different
  glyph than the Lucide one (e.g. `list`, `send`, `image`). → `native:icon` cannot render the
  HomeSide icon set; `hs-icon` needs a closed local Lucide catalog (Level B, UI-004).
- Tests: `Native::test($class,$params,$data,$layout,$platform)` (`mobile/src/Testing/Native.php:26`),
  `TestableComponent::test/tap/press/assertSee/assertElement/assertDispatched`
  (`TestableComponent.php:160,342,358,892,937,1114`), Pest expectations in `PestExpectations.php:29-67`.

## 3. Consumer state (`homeside-mobile`, branch `develop`)

- `config/native-ui.php`: light/dark maps as above; `radius-sm 4 / -md 8 / -lg 12 / -full 9999`;
  `font-sm 14 / -md 16 / -lg 20 / -xl 24`; `fonts.default = 'Inter-Regular'`. No mode key.
- `app/NativeComponents/ListDetail.php:38` is a 1400-line `NativeComponent` exposing state
  (`$listId` :42, `$pending` :49, `$openItemId` :91, `$offline` :139, `$failedItemIds` :142, …),
  and business methods `toggle` (:638), `retryFailed` (:741), `toggleCategory` (:761),
  `openItem` (:845), `saveItem` (:944), `deleteItem` (:974). It injects `LocalStore`,
  `SyncEngine`, `ListsService`, `CatalogService`, `CardColor`.
- `resources/views/native/list-detail.blade.php` renders `native:column → native:scroll-view →
  native:column` with hand-chunked rows (`array_chunk($pending,3)` :184, 2-per-row results :102)
  and **not** `native:list`/`lazy-grid`; cards are `native:pressable` with `@press="toggle(...)"`
  and `@longPress="openItem(...)"` (`:186-190`).
- Routes: `routes/mobile.php:93` (`Route::native('/lists/{list}', ListDetail::class)->layout(AppStackLayout::class)->name('lists.show')`)
  and `:97`.
- Plugins are registered in `app/Providers/NativeServiceProvider.php:38-49` (`NativeUIServiceProvider`,
  `ApkUpdaterServiceProvider`, `CameraServiceProvider`, `ShareServiceProvider`,
  `NetworkServiceProvider`, `ImageCropperServiceProvider`). `vendor:publish --tag=nativephp-plugins-provider --force`
  wipes that list (`README.md:250-251`). No `nativephp.json` in the app itself.
- Repo rules: `AGENTS.md`/`CLAUDE.md` are unmodified Laravel Boost boilerplate; the operative
  rules live in `README.md` (tests `make test` / `php artisan test` :25,35,259, format `make pint` :36,
  CI on push/PR to `develop`).

## 4. Android toolchain and environment

- Host: PHP 8.5.4, Composer 2.9.5, Docker 29.10.1, `/dev/kvm` present. **No JDK, no Android SDK,
  no `adb`, no `gh` CLI on the host.** Network to packagist/github/gradle works (HTTP 200).
- `homeside-mobile` compose (`compose.yaml`): service `app` → image `homeside-mobile-dev:latest`
  (JDK 17, SDK at `/opt/android-sdk`, `ANDROID_HOME`, `JAVA_HOME=/usr/lib/jvm/default-java`),
  workspace mounted `.:/app`, volumes for composer/gradle caches, SDK and `adb-home`.
  Service `emulator` (profile `emulator`) → image `homeside-mobile-emulator:latest`, AVD
  `homeside`, `ANDROID_API` default **35**, `devices: /dev/kvm`, `group_add: KVM_GID`.
- `Makefile` targets: `android` (:75), `emulator-up` (:81), `emulator-build` (:78),
  `android-emulator` (:99, runs `scripts/android-build.sh android` with
  `ADB_SERVER_SOCKET=tcp:emulator:5037`), `plugin-list` (:102), `adb-devices` (:126).
- `scripts/android-build.sh` writes `sdk.dir`, patches `gradle.properties` heap/parallelism and
  ends with `php -d memory_limit=-1 artisan native:run "$@"`.
- `/home/developer/nativephp-plugins-demo` is a Laravel 13 + NativePHP app locked to the same
  `nativephp/mobile 4.9.0` and `mobile-ui 0.11.0`, with `artisan` and `vendor/` present; it is a
  valid scratch app to run `php artisan native:plugin:create` (no Docker/Makefile there).
- `/home/developer/nativephp-apk-updater` is the in-house reference plugin layout:
  `nativephp-plugin` type, `resources/android/src/com/homeside/apkupdater/*.kt`, Gradle Kotlin
  test harness under `tests/native/`, `pint.json`, `phpunit.xml`, `.github/workflows/tests.yml`.
