# HomeSide NativePHP UI

Native design system and reusable EDGE components for HomeSide, built on top of
`nativephp/mobile` 4.9 and `nativephp/mobile-ui` 0.11.

**Platform policy: Android first.** Android is the only validated platform in this release.
Contracts and EDGE composition stay portable so an iOS SwiftUI milestone can follow later;
nothing here claims validated iOS support yet (per-component state lives in
`docs/compatibility.md`).

## What is inside

- **Design tokens** — `design/tokens.json` (single source of truth: colour roles light/dark with
  measured WCAG AA pairs, radii, spacing, typography, motion) plus bundled OFL fonts
  (Inter, Nunito Sans, JetBrains Mono).
- **50 composite (Level A) components** registered with `ComponentRegistry` and shipped as Blade
  views: `hs-text, hs-button, hs-badge, hs-card, hs-icon-button, hs-section-header, hs-separator,
  hs-progress, hs-accordion-header, hs-empty-state, hs-loading-state, hs-error-state, hs-toast,
  hs-confirm-dialog, hs-search-bar, hs-field, hs-select-field, hs-toggle, hs-checkbox-row,
  hs-stepper, hs-color-picker, hs-date-field, hs-segmented-tabs, hs-wizard-stepper, hs-dropdown,
  hs-dropdown-menu, hs-recipe-card, hs-product-tile, hs-product-row, hs-category-header,
  hs-shopping-list-card`.
- **Level B native elements** with a Kotlin Compose renderer: `hs-icon` (closed 105-name Lucide
  catalog with fallback) and `hs-overlay-panel` (zero-gap attached floating panel used by the
  select).
- **Console helpers**: `homeside-ui:doctor` (read-only diagnosis) and `homeside-ui:install-assets`
  (idempotent font/licence copy).
- **Gallery app** (`examples/gallery`): native screens for tokens, icons, foundation, forms,
  feedback, navigation, alerts and shopping, used for the Android validation evidence in
  `docs/captures/`.

## Install in a NativePHP app

See `docs/getting-started.md` for the full steps. Short version:

```bash
composer config repositories.homeside-ui '{"type":"path","url":"../nativephp-ui"}'
composer require homeside/nativephp-ui:@dev
php artisan native:plugin:register homeside/nativephp-ui
php artisan homeside-ui:install-assets
php artisan homeside-ui:doctor
php artisan native:plugin:validate
```

`native:plugin:list` must show both `nativephp/mobile-ui` and `homeside/nativephp-ui`. Adding or
changing a Level B element needs a native rebuild (`php artisan native:run android`), not just a
PHP restart.

## Using a component

```blade
<native:stack class="w-full h-full">
    <native:column class="w-full h-full gap-3 p-4 bg-theme-background">
        <native:hs-text text="Compra semanal" variant="title" />
        <native:hs-badge label="Activo" tone="accent" dot />

        <native:hs-select-field
            label="Categoría"
            :options="$categories"
            value="{{ $category }}"
            :expanded="$categoryOpen"
            @toggle-requested="toggleCategory"
            @value-changed="selectCategory"
            @dismissed="closeCategory"
        />

        <native:hs-product-tile
            key="product-{{ $item['id'] }}"
            :item-id="$item['id']"
            :title="$item['name']"
            :quantity-label="$item['quantity_label']"
            category-color="{{ $item['category_color'] }}"
            :checked="$item['checked']"
            :pending="$item['pending_sync'] ?? false"
            :failed="$item['failed_sync'] ?? false"
            icon="egg"
            @toggle-requested="toggle"
            @edit-requested="openItem"
        />

        <native:hs-overlay-panel :visible="$categoryOpen" :corner-top="0" :corner-bottom="12" @dismiss="closeCategory">
            <!-- floating rows here -->
        </native:hs-overlay-panel>
    </native:column>

    <native:column class="w-full absolute bottom-0 left-0 right-0 gap-2 p-4">
        <native:hs-toast tone="success" title="Producto añadido" description="Guardado en la lista" @dismissed="clearToast" />
    </native:column>
</native:stack>
```

Components are controlled: they receive props and emit intent events; domain state, timers,
sync and permissions stay in the consumer (`docs/adr/0002-consumer-controlled-state.md`).

## Documentation

| Document | Content |
| --- | --- |
| `docs/getting-started.md` | install, assets, validation, troubleshooting |
| `docs/architecture.md` / `docs/adr/` | ADR-001..0005: hybrid levels, state, domain separation, no HTML at runtime, compatibility baseline |
| `docs/theming.md` | tokens, contrast, radii classes, fonts, theme override, category colours |
| `docs/compatibility.md` | per-component Android/iOS state, EDGE alternatives, evidence log |
| `docs/components/*.md` | one doc per tag: props, events, states, a11y, limitations, evidence |
| `docs/inventory.md` | reference HTML + installed SDK audit (path:line) |
| `docs/upstream/mobile-ui-select-children.md` | upstream proposal for `native:select` slots/styling |
| `docs/testing.md` | how to run package, gallery and Android checks |

## Status and roadmap

Version `0.1.0-alpha` (Android validated in the emulator, API 35): see `CHANGELOG.md`.
Not done yet: shopping list/grid with 1000 items benchmark and the pilot integration in
`homeside-mobile` (UI-006/UI-007), the HomeSide module screens, P2 primitives, and the iOS
milestone. `docs/compatibility.md` is the source of truth for what is validated.
