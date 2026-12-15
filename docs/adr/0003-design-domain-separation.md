# ADR-003 — Design separated from domain

## Context

The package ships HomeSide-specific visual components (ProductTile, ExpenseRow, RecipeCard,
HouseholdCard…) but it is distributed independently of the backend and of `homeside-mobile`.

## Decision

1. Components never know endpoints, Eloquent models, tenants, households, permissions or sync
   operations. They accept only serialisable props: strings, bools, ints, arrays of scalars,
   documented string enums.
2. No closures or arbitrary application objects as props.
3. The consumer builds view models in `app/Support/Ui` and passes minimal data: text already
   translated, validated colour, opaque id, state flags, formatted labels.
4. Category colours are application data: the component validates the hex format, derives tint
   and border from the palette and guarantees legible text; an invalid or missing colour falls
   back to a semantic token. No category name is hardcoded.
5. No `App\*`, Eloquent, HTTP client or auth facade is imported under `src/`; a static
   architecture test enforces it.
6. Fixture data from the Stitch designs stays in `examples/gallery` and tests only.

## Consequences

- The package can be published and tested with deterministic local fixtures.
- Domain behaviour (OCR, recurrence, invitations, AI) stays in the consumer; the package only
  renders the states the consumer authorises.
