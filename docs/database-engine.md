# Database Engine

## Supported Databases

IgniteGen 4 currently supports **MySQL / MariaDB** only. Additional drivers (PostgreSQL, SQLite) are planned for a future release.

## Schema Reading

`IgniteGen\Libraries\Schema\SchemaReader` connects to the configured database and reads:

- **Tables** — via CI4's `$db->listTables()`
- **Columns** — via CI4's `$db->getFieldData($table)` (name, type, length, nullable, default, primary key)
- **Foreign Keys** — via a direct `information_schema.KEY_COLUMN_USAGE` query, since CI4 does not expose FK metadata natively

## Configuration

Database credentials live in `.env`:

```
database.default.hostname = localhost
database.default.database = myapp
database.default.username = root
database.default.password = secret
database.default.DBDriver = MySQLi
database.default.port     = 3306
```

## Migrations

The `MigrationGenerator` produces a CI4 migration from the live schema. This is useful for:

- Documenting an existing database in version control.
- Recreating the schema in a fresh environment.

Run migrations after generation:

```bash
php spark migrate
```
