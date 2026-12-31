# Code Generator

## How It Works

The generator pipeline runs in this order for each selected table:

1. **SchemaReader** connects to MySQL and returns column metadata.
2. **ModelGenerator** produces a CI4 Model with `$allowedFields`, timestamps, schema-derived validation rules and a custom block.
3. **ControllerGenerator** produces a controller with List / Add / Edit / View / Delete methods, each wrapped in `BEGIN CUSTOM` / `END CUSTOM` hooks.
4. **ViewGenerator** produces Bootstrap 5 views for each selected page type, plus the shared `app/Views/layouts/main.php` layout.
5. **MigrationGenerator** produces a CI4 Migration documenting the table schema.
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
| Migrations | `app/Database/Migrations/<timestamp>_Create<Table>Table.php` |
| Routes | `app/Config/Routes-Generated.php` |

Generated classes use the `App\Models` and `App\Controllers` namespaces, so they are part of the running application immediately.

Set `ignitegen.outputPath` to any other folder (for example `export`) to write an application skeleton under `<folder>/app/…` instead; nothing is registered in the live application in that mode.

## Route Registration

`app/Config/Routes.php` loads `app/Config/Routes-Generated.php` after the IgniteGen UI routes, guarded by `file_exists`, so the file only matters once it exists. It contains one route group per table from the most recent generation run:

- `GET <base>` for the list page
- `GET|POST <base>/add`
- `GET|POST <base>/edit/(:num)`
- `GET <base>/view/(:num)`
- `GET|POST <base>/delete/(:num)` (emitted when add or edit pages are generated)

Only the page types selected for a table are emitted. Unselecting a table and generating again removes its route group, because the file is rebuilt from exactly the tables chosen in the latest run. Controller and view files are not deleted; selecting the table again re-registers its routes.

## Authentication

Each generated route group applies CodeIgniter Shield's `session` filter (alias registered by Shield) unless the table's **Require login** option was unchecked in the UI. The filter alias can be changed via `ignitegen.authFilterAlias`. IgniteGen does not implement its own authentication for generated pages.

## Validation Rules

The model generator derives `$validationRules` from the schema:

- `required` when a column is NOT NULL and has no database default.
- `max_length[N]` for string columns that report a length.
- `integer` for integer columns, `decimal` for decimal/numeric/float columns.
- `valid_email` / `valid_date` when the UI input type is email or date.

Field configuration saved in the Tables screen overrides the schema-derived values where present: labels are emitted as rule labels and in the generated views, and a checked **Required** flag always emits `required`. `permitted_char_set` is never generated automatically, because the column character repertoire cannot be derived safely from the schema.

Field input types also drive the generated form controls (`text`, `number`, `email`, `textarea`, `select`, `date`, `file`), and searchable fields become filters on the generated list page.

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

## Running the Generator

Open `/ignitegen/generate` in your browser, select the tables and page types, and click **Generate**. Per-table page, field and login configuration is stored by the Tables screen and wins over the run-time defaults.

## Tests

```bash
vendor/bin/phpunit
```

`tests/CustomBlockPreservationTest.php` covers custom-block preservation across regeneration, idempotent route rewriting with manual routes kept, and schema-derived model validation.
