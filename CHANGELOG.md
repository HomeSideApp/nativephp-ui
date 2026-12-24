# Changelog

All notable changes to this project are documented here. Format: Keep a Changelog; versioning: SemVer.

## [Unreleased]

### Added
- `hs-multiselect`: multiple selector with searchable overlay, selected chips, empty state and "Limpiar" footer.
- `hs-avatar` (image/initials fallback, sizes 32/40/48dp, group counter), `hs-skeleton` (circle/line/block) and `hs-spinner` (activity indicator with label).
- CI workflow (Pint + PHPUnit) and `Release` workflow that only creates `v*` tags after green gates; tag ruleset in `scripts/tag-ruleset.json` and `docs/releasing.md`.
- `hs-sheet` pattern doc: sheets use `native:bottom-sheet` with `detents="fit"` (content-sized) instead of full-height panels.
- `hs-list-card`: list summary card with cover/icon tile, scope pill, pending pill and open/edit/delete actions.
- P1 functional components: `hs-tag-chip`, `hs-status-banner`, `hs-image-preview`, `hs-bottom-actions`, `hs-sheet-header`, `hs-attachment-row`, `hs-icon-picker`, `hs-ingredient-row`, `hs-recipe-step-card`, `hs-timer-display`, `hs-expense-row`, `hs-balance-card`, `hs-split-person-row`, `hs-household-card`, `hs-member-row`, `hs-setting-row`, `hs-invitation-row` and `hs-recent-product-chip`.

### Changed
- `hs-confirm-dialog`: now a content-sized bottom sheet (`native:bottom-sheet detents="fit"`) instead of a full-screen `native:modal`.
- `hs-sheet-header`: new `description` prop (title + description + close, per the design kit).
- `hs-bottom-actions`: new `bordered` prop for the sheet footer top border.
- `hs-shopping-list-card`: new optional `show-progress` prop (default `true`, existing behaviour unchanged); `false` hides the progress block for callers without item counts.
- `hs-category-header`: the counter is hidden when `count <= 0` instead of rendering `0`.
- `hs-field`: `keyboard` now accepts `decimal` (passed through to the native input; previously coerced to `text`).
- `hs-product-tile` and `hs-recent-product-chip`: with an empty `icon` and no image, the uppercase initial of `title` is shown.

## [0.1.0-alpha] - 2026-12-16

First alpha for Android (emulator API 35 validated; iOS not built).

### Added

- Design tokens (`design/tokens.json`) as source of truth: light/dark colour roles with WCAG AA
  proof (`tests/Unit/ContrastTest.php`), radii/spacing/typography/motion, bundled OFL fonts
  (Inter, Nunito Sans, JetBrains Mono) and licences.
- Theme helpers: `NativeUiTheme` exporter, non-destructive `ThemeMerger`, `CategoryColor` tinting
  with light/dark pairs and semantic fallback, `homeside-ui:doctor`, `homeside-ui:install-assets`.
- 26 Level A EDGE components: foundation (`hs-text, hs-button, hs-badge, hs-card,
  hs-icon-button, hs-section-header, hs-separator, hs-progress, hs-accordion-header`), feedback
  (`hs-empty-state, hs-loading-state, hs-error-state, hs-toast, hs-confirm-dialog`), forms
  (`hs-search-bar, hs-field, hs-select-field, hs-toggle, hs-checkbox-row, hs-stepper,
  hs-color-picker, hs-date-field`), navigation (`hs-segmented-tabs, hs-wizard-stepper,
  hs-dropdown, hs-dropdown-menu`), domain kits (`hs-recipe-card, hs-product-tile, hs-product-row`).
- Level B elements (Kotlin/Compose renderers): `hs-icon` with a closed 91-icon Lucide 1.92.0
  catalog and fallback; `hs-overlay-panel` floating zero-gap attached panel (powers the select).
- Gallery app (`examples/gallery`) with tokens, icons, foundation, forms, feedback, navigation,
  alerts and shopping screens plus EDGE tree tests (62 tests) and a System/Light/Dark theme toggle.
- Documentation: inventory, ADRs 0001–0005, theming, compatibility matrix with evidence log, one
  doc per component, getting started, testing, upstream proposal for `native:select`.
- `examples/gallery` screenshots for every validated state in `docs/captures/`.
- Laravel Boost guidelines (`resources/boost/guidelines/core.blade.php`) loaded by
  `php artisan boost:install` in host apps.



- UI-001: design and SDK inventory (`docs/inventory.md`), compatibility matrix
  (`docs/compatibility.md`), ADR-001..ADR-005.
- UI-002: hybrid package bootstrap, `examples/gallery` app, `hs-card` composite component.
- UI-003: `design/tokens.json` source of truth, WCAG AA contrast tests, bundled OFL fonts,
  non-destructive theme merge, `homeside-ui:doctor` and `homeside-ui:install-assets`.
- UI-004: `hs-icon` Level B element with closed Lucide 1.92.0 catalog (84 names) and fallback.
- UI-005: P0 foundation, forms, feedback and navigation composites (15 components) with docs
  and EDGE tree tests.
