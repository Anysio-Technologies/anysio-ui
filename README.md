# anysio/ui

Shared Blade components for every Anysio system (Anysio PMS, Anysio Hub, Anysio Social Media),
so buttons, forms, modals and tables look and work the same everywhere.

Pages keep the usual names: `<x-form.primary-button>`, `<x-modal>`, `<x-table.th>` and so on.
A system's own `resources/views/components` file with the same name is used instead of the
shared one: only do that when the system really needs something different, and say why in the file.

## What belongs here

Only components that two or more systems use: form fields, buttons, modals, dropdowns, navigation
links, table headers. A component only one system uses (leases, maintenance, subscriptions) stays
in that system.

## Page components

`<x-ui.page-header>`, `<x-ui.card>`, `<x-ui.table>` with `<x-ui.empty-row>`, and `<x-ui.badge status="paid">`,
whose colours follow the Anysio theme (green good, amber waiting, red problem, blue in progress, grey void).

## Dialogs and dates

- `<x-modals.confirmation-modal id="delete-post" title="Delete this post?">` is the titled Anysio dialog with an X button.
  Open it with `$dispatch('open-delete-post')`, close it with `$dispatch('close-delete-post')`. It shakes, and stays open,
  when the user clicks outside it. Its open state is an Alpine variable named after the id (`deletePost`), so pick an id
  that is not already a variable on the page.
- `<x-form.date-input id="from" name="from" :value="...">` shows dd/mm/yyyy and sends yyyy-mm-dd.
  `mode="month"` picks a month, `mode="datetime"` adds a 24-hour time (sends `Y-m-d H:i`).
- `<x-form.input-select :submit-on-change="true">` submits its form when an option is picked (list filters).
- `<x-form.secondary-button href="...">` renders a link styled as the button; `size="sm"` makes it smaller.
- `<x-form.form :preserve-textarea-enter="true">` keeps Enter as a new line in text boxes (the form otherwise moves
  to the next field on Enter). Upload forms pass `enctype="multipart/form-data"`.

## Changing a component

Change it here, never in a copy inside a system. Then bump `version` in `composer.json` and run
`composer update anysio/ui` in each system (in Docker: `docker compose exec app composer update anysio/ui`).

## Using it in a system (local Docker)

1. In the system's `composer.json`: `"anysio/ui": "^1.0"` in `require`, and a path repository
   `{"type": "path", "url": "../anysio-ui", "options": {"symlink": true}}`.
2. In `compose.yaml`, mount the folder beside the project: `- ../anysio-ui:/var/www/anysio-ui:ro`.
3. In `tailwind.config.js` `content`: `'../anysio-ui/resources/views/**/*.blade.php'` and
   `'./vendor/anysio/ui/resources/views/**/*.blade.php'`, so Tailwind keeps the classes these files use.
4. Delete the system's own copies of the shared files.
