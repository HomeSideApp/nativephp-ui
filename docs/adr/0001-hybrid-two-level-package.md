# ADR-001 — One hybrid package, two implementation levels

## Context

HomeSide needs a design system that renders 100% natively on top of `nativephp/mobile` 4.9.0
and `nativephp/mobile-ui` 0.11.0 without forking either package. The installed SDK offers two
extension points (verified in `docs/inventory.md` §2.4–2.5):

- EDGE composite components: `Native\Mobile\Edge\NativeComponent` subclasses with a Blade view,
  registered through `ComponentRegistry::components([...])`.
- Native elements: a PHP `Element` + `NativeBladeComponent` pair declared in `nativephp.json`
  with a renderer per platform (`android_renderer`, `ios_renderer`), where only one renderer is
  required by the manifest parser.

## Decision

1. **Level A (EDGE composition) is the default** for every component that a composition of
   official primitives can express. It stays native because EDGE compiles to native views.
2. **Level B (custom renderer) is used only** when a composition is not viable, a high-frequency
   gesture must stay on the UI thread, or a profile proves composition insufficient. The first
   and currently only justified case is `hs-icon`: `native:icon` renders Material ligature
   names and covers only 28 of the 84 Lucide names by exact name, with different glyphs.
3. The package is `type: nativephp-plugin` because it ships Level B elements; Level A
   components are registered from the Laravel `ServiceProvider`.
4. Both levels live in the same repository but never duplicate a behaviour: a composite
   component does not re-implement an element, and an element does not re-implement a component.
5. The `nativephp.json` manifest declares only elements that exist and have a functional,
   tested Kotlin renderer. No `ios_renderer` is declared until a Swift renderer exists and
   compiles; `ios.min_version` stays because `native:plugin:validate` requires it
   (`PluginValidateCommand.php:193`).
6. `self_closing` is written by the scaffolder but has no consumer in `mobile/src`; it is
   carried for scaffold compatibility and never relied on.

## Consequences

- Android is the only validated platform; iOS stays `pending` for Level A and `not implemented`
  for Level B elements, tracked per component in `docs/compatibility.md`.
- Adding a Level B element forces a full Android rebuild gate; Level A components only need the
  PHP/EDGE test suite plus a gallery run.
