# Architecture

IgniteGen 4 is a code-generation and application framework built on top of CodeIgniter 4. It has two layers:

## Layer 1 — The Framework (this repo)

The framework itself is a standard CI4 application extended with the `ignitegen/` module. It provides:

- **SchemaReader** — reads MySQL metadata (tables, columns, foreign keys) from the live database.
- **CodeGenerator** — orchestrates generation of Models, Controllers, Views, and Migrations for each table.
- **Mailer** — PHPMailer wrapper for SMTP email on add/edit events.
- **IgniteGen Web UI** — a PHP web application at `/ignitegen` for configuring and triggering generation.
- **CI4 Shield authentication** — pre-configured in the repository (`app/Config/Auth*.php` and the Shield wiring in `app/Config/Autoload.php`, `Routes.php`, `Security.php`), so a fresh clone needs `php spark migrate --all` and `php spark shield:user create` instead of any `shield:setup` step.

## Layer 2 — Generated Applications

By default the generator writes straight into the live application (`app/`), producing classes in the `App\Models` and `App\Controllers` namespaces:

- `app/Models/`
- `app/Controllers/`
- `app/Views/<table>/` plus `app/Views/layouts/`
- `app/Database/Migrations/`
- `app/Config/Routes-Generated.php` — route groups for the generated pages, protected by Shield's `session` filter unless login was disabled per table

Setting `ignitegen.outputPath` to another folder exports the same skeleton under `<folder>/app/` without touching the running application.

## Custom Code Protection

Generated files include named custom blocks:

```php
// BEGIN CUSTOM:custom_methods
// Your code here — preserved on every regeneration.
// END CUSTOM
```

The generator reads existing files before writing, extracts all `BEGIN CUSTOM` / `END CUSTOM` blocks, and injects them back into the freshly generated output. Code outside these blocks is replaced.

## Directory Layout

```
ignitegen4/
├── app/                    CI4 application (framework)
├── ignitegen/              IgniteGen module (generator + web UI)
│   ├── Config/
│   ├── Controllers/        Web UI controllers
│   ├── Libraries/
│   │   ├── Generator/      Code generators (Model, Controller, View, Migration)
│   │   ├── Schema/         Database schema reader
│   │   └── Mail/           PHPMailer wrapper
│   └── Views/              Web UI views
├── resources/
│   ├── js/                 JavaScript entry points (Vite)
│   └── scss/               SCSS entry points and themes
├── public/                 Web root
├── writable/               CI4 caches, logs, sessions, IgniteGen UI state
├── docs/                   Documentation
└── tests/                  PHPUnit tests
```

## Request Lifecycle

1. All HTTP requests enter through `public/index.php`. When the repository folder is hosted inside Apache's document root (htdocs-style subfolder hosting), the root `.htaccess` denies direct access to framework files and forwards requests into `public/index.php`, so the front controller is reached without a `/public` URL prefix.
2. CI4 router matches the URI.
3. If the route is under `/ignitegen`, the `ignitegen_auth` filter verifies the admin key.
4. Routes for generated pages come from `app/Config/Routes-Generated.php` and are protected by Shield's `session` filter unless a table opts out.
5. The matched controller runs and returns a view or redirect.
