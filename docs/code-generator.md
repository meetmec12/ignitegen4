# Code Generator

## How It Works

The generator pipeline runs in this order for each selected table:

1. **SchemaReader** connects to MySQL and returns column metadata.
2. **ModelGenerator** produces a CI4 Model with `$allowedFields`, timestamps, and a custom block.
3. **ControllerGenerator** produces a ResourceController with List / Add / Edit / View / Delete methods, each wrapped in `BEGIN CUSTOM` / `END CUSTOM` hooks.
4. **ViewGenerator** produces Bootstrap 5 views for each selected page type.
5. **MigrationGenerator** produces a CI4 Migration documenting the table schema.

All files are written by `CodeGenerator::writeWithCustomBlocks()`, which preserves any existing custom blocks before overwriting.

## Custom Code Blocks

Add your code inside named blocks. The name after the colon must be unique within the file:

```php
// BEGIN CUSTOM:before_list
$data['extra'] = $this->someService->getData();
// END CUSTOM
```

You can add new blocks anywhere in a generated file. They are detected by label and restored on the next generation run.

## Running the Generator

Open `/ignitegen/generate` in your browser, select the tables and page types, and click **Generate**.

Files are written to the path configured in `ignitegen.outputPath` (default: `generated/`).

## CLI (Spark)

Future versions will expose generation as Spark commands:

```bash
php spark ignitegen:generate users
php spark ignitegen:generate --tables=users,products --pages=list,add,edit
```
