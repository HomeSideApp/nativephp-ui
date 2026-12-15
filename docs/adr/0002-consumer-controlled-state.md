# ADR-002 — Consumer-controlled state

## Context

HomeSide keeps domain state (optimistic list items, outbox, sync flags) in `homeside-mobile`
services. `ListDetail` already owns `$pending`, `$offline`, `$failedItemIds` and the business
methods `toggle/openItem/saveItem` (`app/NativeComponents/ListDetail.php:42-150,638-1000`).
A design-system component that caches or persists state would fork that logic.

## Decision

1. Screens keep domain state. Components receive props and emit **intents** with a minimal
   payload: `pressed`, `toggle-requested`, `edit-requested`, `value-changed`, `dismissed`,
   `action-requested`, etc. A component never persists, never calls the network, never decides
   authorisation.
2. Local presentation state (focus, animation, scroll position, transient visibility) is
   allowed inside a component when it cannot be confused with persistent data.
3. Collections use stable keys derived from the domain id (`key="product-{{ $id }}"`). Never
   array positions.
4. An action is bound either through an emitted event on the tag or through an ancestor
   `#[On]` handler, never both for the same intent: `emit()` bubbles to both
   (`NativeComponent.php:5330-5350`), so binding both would double-write.
5. Long press and tap are distinct intents (`@press` → `toggle`, `@longPress` → `openItem`).
   If a device fires both, the component test must pin the single-intent behaviour before
   release.
6. Money is passed as localised text or integer minor units plus a formatter contract; never a
   float account value.

## Consequences

- Components are stateless with respect to the domain, so the Edge tree assertions can prove
  "one handler, one payload, zero business side effects".
- Consumers write a thin view-model adapter (`app/Support/Ui`) instead of passing Eloquent
  models.
