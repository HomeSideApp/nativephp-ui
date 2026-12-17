# hs-list-card

Shopping list summary card for "Mis listas" (cover or icon tile, scope pill, pending pill, open/edit/delete actions).
Level A (EDGE), class `HomeSide\NativeUi\Components\Shopping\ListCard`. Introduced in 0.2.0.

| Prop (Blade) | Type | Default | Notes |
| --- | --- | --- | --- |
| `list-id` | string | `''` | emitted back on every action; empty id never emits |
| `title` | string | `''` | list name |
| `subtitle` | string | `''` | e.g. "Casa · 7 por comprar" |
| `scope-label` | string | `''` | scope pill text (Casa / Personal) |
| `pending-label` | string | `''` | pending pill text; hidden when empty |
| `cover-source` | string | `''` | optional cover image; when empty the icon tile is shown |
| `icon` | string | `shopping-basket` | catalog icon for the tile |
| `scope-icon` | string | `home` | catalog icon inside the scope pill |
| `open-label` | string | `Abrir lista` | primary button text |
| `edit-label` | string | `Editar lista` | accessibility label for the pencil button |
| `delete-label` | string | `Eliminar lista` | accessibility label for the trash button |

## Events

| Event | Payload | Notes |
| --- | --- | --- |
| `open-requested` | string listId | primary button (`ref="open-{{listId}}"`) |
| `edit-requested` | string listId | pencil button (`ref="edit-{{listId}}"`) |
| `delete-requested` | string listId | trash button (`ref="delete-{{listId}}"`) |
