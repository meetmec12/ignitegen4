# IgniteGen 4

An open-source, database-driven application development and code-generation framework built on [CodeIgniter 4](https://codeigniter.com).

IgniteGen 4 reads your MySQL database schema and generates a complete CI4 application — Models, Controllers, Bootstrap 5 Views, and Migrations — through a browser-based UI. Custom code you add inside protected blocks is preserved on every regeneration.

---

## Features

- **Web-based generator UI** — configure, preview, and generate directly in your browser at `/ignitegen`
- **CRUD generation into the live app** — List, Add, Edit, View pages per table, written to `app/` with clean Bootstrap 5 markup
- **Route registration & Shield auth** — generated routes live in `app/Config/Routes-Generated.php` and are protected by Shield's `session` filter unless a table opts out
- **Schema-derived validation** — model rules (required, max_length, integer/decimal, email/date) come from MySQL metadata, overridable per field in the UI
- **Custom code protection** — `// BEGIN CUSTOM` / `// END CUSTOM` blocks survive every regeneration
- **Multiple Bootstrap 5 themes** — default, dark, and minimal; add your own with two SCSS files
- **PHPMailer integration** — SMTP email, with per-table add/edit notification toggles and subject templates in the UI
- **CI4 Shield authentication** — official CI4 auth library for the generated app and the UI; its config (`app/Config/Auth*.php`) and wiring are tracked here, so clones only run `php spark migrate --all` and `php spark shield:user create` — never `shield:setup`
- **MySQL support** — full schema introspection including foreign keys

---

## Requirements

| Requirement | Version |
|---|---|
| PHP | 8.1+ |
| Composer | 2.x |
| Node.js | 18+ |
| MySQL | 5.7+ / 8.x |
| CodeIgniter | 4.5+ |

---

## Installation

```bash
# 1. Clone the repository
git clone https://github.com/meetmec12/ignitegen4.git
cd ignitegen4

# 2. Install PHP dependencies
composer install

# 3. Install Node dependencies and build front-end assets
npm install
npm run build

# 4. Copy and configure environment
cp .env.example .env
# Edit .env — set database credentials, ignitegen.adminKey, mail settings,
# and the Shield sender (email.fromEmail / email.fromName)

# 5. Generate the CI4 encryption key
php spark key:generate --force

# 6. Create the database (e.g. CREATE DATABASE ignitegen4;) and run every
#    migration group — framework, Shield, and Settings — in one pass
php spark migrate --all

# 7. Create the first Shield user
php spark shield:user create

# 8. Open the app in your browser: http://localhost/ignitegen4/
```

No web server document root change is needed for XAMPP/htdocs-style
hosting: the repository-root `.htaccess` turns directory listings off,
hard-denies direct web access to `.env`, `app/`, `vendor/`, the
`ignitegen/` module sources, and other framework files, and transparently
forwards every remaining request into `public/` — so the application (and
the IgniteGen UI at `/ignitegen`) answers at `http://localhost/<folder>/`
without typing `/public`. Production servers should still point the
virtual host's document root at `public/` and set `app.baseURL` in `.env`
to that URL.

Shield ships pre-configured in this repository: `app/Config/Auth.php`,
`AuthGroups.php`, and `AuthToken.php` are tracked, and the Shield helper,
route, and CSRF wiring in `app/Config/Autoload.php`, `Routes.php`, and
`Security.php` is already applied. Do not run `php spark shield:setup` in a
clone — it would rewrite those tracked files and conflict with later pulls.

---

## Generating Code

1. Open `http://yourapp.com/ignitegen` in your browser.
2. Enter your admin key (set in `.env` as `ignitegen.adminKey`).
3. Configure tables in **Tables**: which pages to generate, field labels, input types, required and searchable fields, and whether generated pages require login.
4. Go to **Generate**, select your tables and page types, and click **Generate**.

Files are written straight into the live application:

| Artifact | Destination |
|---|---|
| Models | `app/Models/<Table>Model.php` |
| Controllers | `app/Controllers/<Table>Controller.php` |
| Views | `app/Views/<table>/` and `app/Views/layouts/main.php` |
| Migrations | `app/Database/Migrations/` |
| Routes | `app/Config/Routes-Generated.php` |

Generated classes use the `App\Models` / `App\Controllers` namespaces and are live immediately. The routes file holds one group per table from the most recent run and applies Shield's `session` filter to each group unless login was disabled for that table; regenerate to refresh it. Set `ignitegen.outputPath` to another folder to export a standalone application skeleton under `<folder>/app/` instead.

Run the generator test suite with:

```bash
vendor/bin/phpunit
```

---

## Custom Code Blocks

Generated controllers and views contain named blocks you can safely edit:

```php
// BEGIN CUSTOM:before_list
// Your code here — this block survives regeneration.
// END CUSTOM
```

You can add new blocks anywhere in a generated file. The generator finds them by label and restores them on the next run.

---

## Front-End Assets

Assets are managed with [Vite](https://vitejs.dev).

```bash
npm run dev      # development server with hot reload
npm run build    # production build → public/assets/
npm run watch    # watch mode
```

Themes live in `resources/scss/themes/`. Each theme folder contains a `_variables.scss` (Bootstrap overrides) and an `_overrides.scss` (post-compile CSS). See [docs/theme-engine.md](docs/theme-engine.md).

---

## Mail

PHPMailer is used for email triggered on record add or edit. Configure SMTP credentials in `.env`:

```
mail.host     = smtp.example.com
mail.port     = 587
mail.username = user@example.com
mail.password = secret
mail.encryption = tls
mail.adminAddr = admin@example.com
```

`mail.adminAddr` (falling back to `mail.fromAddr`) is the default recipient used by the `admin` token.

Per-table notifications are configured in the **Tables** screen: enable **Send a mail notification**, choose the **Notify on add** / **Notify on edit** toggles, enter recipients (email addresses or `admin`), and optionally set the subject templates with the `{table}` and `{id}` placeholders. A notification is sent only for tables with notifications enabled and only after the record has been saved successfully; a failed send is logged and never breaks the save.

Use the mailer in a controller or model event:

```php
use IgniteGen\Libraries\Mail\Mailer;

$mailer = new Mailer();
$mailer->to('recipient@example.com')
       ->subject('Record saved')
       ->body('<p>A record was updated.</p>')
       ->send();
```

---

## Versioning

IgniteGen 4 follows [Semantic Versioning](https://semver.org). The IgniteGen version is independent of the CodeIgniter version it targets.

| IgniteGen | CodeIgniter |
|---|---|
| 1.x | 4.5.x |

---

## Documentation

- [Architecture](docs/architecture.md)
- [Code Generator](docs/code-generator.md)
- [Theme Engine](docs/theme-engine.md)
- [Database Engine](docs/database-engine.md)
- [Roadmap](docs/roadmap.md)

---

## Contributing

Contributions are welcome. Please open an issue before submitting a pull request so the change can be discussed first.

See [CONTRIBUTING.md](CONTRIBUTING.md).

---

## License

MIT — see [LICENSE](LICENSE).
