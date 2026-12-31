# Code Generator

## How It Works

The generator pipeline runs in this order for each selected table:

1. **SchemaReader** connects to MySQL and returns column metadata.
2. **ModelGenerator** produces a CI4 Model with `$allowedFields`, schema-derived validation rules and a custom block. `$useTimestamps` (with `createdField`/`updatedField`) is only enabled when the table actually has `created_at` and `updated_at` columns; tables without them get `$useTimestamps = false` and neither field assignment.
3. **ControllerGenerator** produces a controller with List / Add / Edit / View / Delete methods, each wrapped in `BEGIN CUSTOM` / `END CUSTOM` hooks.
4. **ViewGenerator** produces Bootstrap 5 views for each selected page type, plus the shared `app/Views/layouts/main.php` layout.
5. **MigrationGenerator** produces a CI4 Migration documenting the table schema: the detected primary key column, mapped column types, and database defaults rendered as PHP literals (`RawSql` for expression defaults such as `CURRENT_TIMESTAMP`).
6. **RouteGenerator** rewrites `app/Config/Routes-Generated.php` from the tables of the current run.

All files are written by `CodeGenerator::writeWithCustomBlocks()`, which preserves any existing custom blocks before overwriting.

## Output Paths

With the default configuration (`ignitegen.outputPath = 'app'`) generation writes directly into the live application:

| Artifact | Destination |
|---|---|
| Models | `app/Models/<Table>Model.php` |
| Controllers | `app/Controllers/<Table>Controller.php` |
| Views | `app/Views/<table>/<page>.php` |
| Layout | `app/Views/layouts/main.php` |
| Migrations | `app/Database/Migrations/<table-stamp>_Create<Table>Table.php` (one stable file per table, rewritten in place) |
| Routes | `app/Config/Routes-Generated.php` |

Generated classes use the `App\Models` and `App\Controllers` namespaces, so they are part of the running application immediately.

Set `ignitegen.outputPath` to any other folder (for example `export`) to write an application skeleton under `<folder>/app/…` instead; nothing is registered in the live application in that mode.

## Route Registration

`app/Config/Routes.php` loads `app/Config/Routes-Generated.php` after the IgniteGen UI routes, guarded by `file_exists`, so the file only matters once it exists. It contains one route group per table from the most recent generation run:

- `GET <base>` for the list page
- `GET|POST <base>/add`
- `GET|POST <base>/edit/(:num)`
- `GET <base>/view/(:num)`
- `POST <base>/delete/(:num)` (emitted when add or edit pages are generated; deletes are POST-only so the CSRF filter always covers them)

Only the page types selected for a table are emitted, and the generated views render their Add/Edit/View/Delete actions only for page types that are part of the same selection, so a link never points at a route that was not registered. Delete actions are inline POST forms carrying `csrf_field()`. Unselecting a table and generating again removes its route group, because the file is rebuilt from exactly the tables chosen in the latest run. Controller and view files are not deleted; selecting the table again re-registers its routes.

Every action URL the generated views emit (Add/Edit/View/Delete actions, the search form and its reset link, cancel links) and every redirect the generated controller performs is built with the CodeIgniter URL helpers — `site_url('<table>/…')` for routes and `base_url('assets/…')` for stylesheet and script tags, including in the shared layout. Nothing is hardcoded root-relative, so generated pages keep working when the application is installed under a subfolder path such as `http://localhost/<folder>/public/`, exactly like the IgniteGen UI itself.

## Authentication

Each generated route group applies CodeIgniter Shield's `session` filter (alias registered by Shield) unless the table's **Require login** option was unchecked in the UI. The filter alias can be changed via `ignitegen.authFilterAlias`. IgniteGen does not implement its own authentication for generated pages.

## Validation Rules

The model generator derives `$validationRules` from the schema:

- `required` when a column is NOT NULL and has no database default.
- `max_length[N]` for string columns that report a length.
- `integer` for integer columns, `decimal` for decimal/numeric/float columns.
- `valid_email` / `valid_date` when the UI input type is email or date.

Field configuration saved in the Tables screen overrides the schema-derived values where present: labels are emitted as rule labels and in the generated views, and a checked **Required** flag always emits `required`. `permitted_char_set` is never generated automatically, because the column character repertoire cannot be derived safely from the schema.

Field input types also drive the generated form controls (`text`, `number`, `email`, `textarea`, `select`, `date`, `file`), searchable fields become filters on the generated list page, and labels are stored markup-free (the Tables screen strips characters outside a plain-text repertoire) and HTML-escaped again when they are written into generated view markup.

## Mail Notifications

Each table can send a notification after a successful add or edit. Nothing is sent unless the table's **Send a mail notification** checkbox is checked in the Tables screen, and a message only goes out after the record has actually been saved.

Per-table settings (stored with the rest of the table configuration):

- **Enabled** — master switch; unchecked means the generated controller contains no mail code at all.
- **Notify on add / Notify on edit** — independent toggles, both on by default when notifications are enabled.
- **Recipients** — comma-separated email addresses, plus the token `admin` for the default recipient.
- **Subject templates** — plain-text templates for the add and edit notifications, defaulting to `Record added: {table} #{id}` and `Record updated: {table} #{id}`. The placeholders `{table}` and `{id}` are substituted at send time.

The `admin` token resolves to `mail.adminAddr` from `.env`, falling back to `mail.fromAddr`. When neither key is set, the notification for that recipient is skipped and a warning is logged; nothing crashes. Recipient addresses are validated with `FILTER_VALIDATE_EMAIL` before sending, and invalid entries are skipped rather than failing the request.

Failure behavior: mail sending happens after the save inside the generated controller, wrapped in `try`/`catch`. A failed send is logged with `service('log')->error(...)` including the Mailer error message; the saved record stays saved and the user sees the normal success redirect. The message body contains only the table name and the record ID — never field values — so record data cannot leak into email.

The generated mail code lives in dedicated custom blocks, `after_add_success_mail` and `after_edit_success_mail`, placed right after the existing `after_add_success` / `after_edit_success` hooks. While the block still contains its machine marker line (`// Machine-generated mail notification — remove this line to take ownership of this block.`), regeneration rewrites the block from your saved settings, so recipient or subject changes propagate on the next run. Remove that marker line and the block becomes yours: it is then preserved verbatim across every regeneration, exactly like the other custom blocks (remember to add the `use IgniteGen\Libraries\Mail\Mailer;` import yourself if you keep using the wrapper). PHPMailer remains the transport; the wrapper is `IgniteGen\Libraries\Mail\Mailer`.

## Custom Code Blocks

Add your code inside named blocks. The name after the colon must be unique within the file:

```php
// BEGIN CUSTOM:before_list
$data['extra'] = $this->someService->getData();
// END CUSTOM
```

Blocks shipped in the generated templates are restored into the freshly generated file. Blocks you add under a new label are also carried over: the generator re-appends them at the end of the file (inside the class, before the closing brace, for class files) when the new template has no block with that label. In generated views the markers appear as PHP islands:

```php
<?php // BEGIN CUSTOM:after_table ?>
<p>Custom markup survives regeneration.</p>
<?php // END CUSTOM ?>
```

The generated routes file carries one block, `custom_routes`; any `$routes->…` calls placed inside it survive every regeneration.

`tests/MailGenerationTest.php` covers per-table mail notification emission: mail code appears only when enabled, the add/edit blocks follow their notify flags, the emitted block contains the try/catch with logging, and a developer-modified mail block survives regeneration.

## Running the Generator

Open the Generate screen of the IgniteGen UI — `site_url('ignitegen/generate')`, which resolves to `<baseURL>/ignitegen/generate` (for example `http://localhost/<folder>/public/ignitegen/generate`) — select the tables and page types, and click **Generate**. Per-table page, field and login configuration is stored by the Tables screen and wins over the run-time defaults.

## Tests

```bash
vendor/bin/phpunit
```

`tests/CustomBlockPreservationTest.php` covers custom-block preservation across regeneration, idempotent route rewriting with manual routes kept, and schema-derived model validation. `tests/MigrationIdempotencyTest.php` covers the stable per-table migration file (regeneration adds no second file, custom blocks inside it survive), schema-faithful migration code, model timestamps driven by the real columns, POST-only delete routes, route/view agreement with the selected page types, and helper-based URL emission in the generated views and layout.
