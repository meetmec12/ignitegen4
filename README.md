# IgniteGen 4

An open-source, database-driven application development and code-generation framework built on [CodeIgniter 4](https://codeigniter.com).

IgniteGen 4 reads your MySQL database schema and generates a complete CI4 application — Models, Controllers, Bootstrap 5 Views, and Migrations — through a browser-based UI. Custom code you add inside protected blocks is preserved on every regeneration.

---

## Features

- **Web-based generator UI** — configure, preview, and generate directly in your browser at `/ignitegen`
- **CRUD generation** — List, Add, Edit, View pages per table, with clean Bootstrap 5 markup
- **Custom code protection** — `// BEGIN CUSTOM` / `// END CUSTOM` blocks survive every regeneration
- **Multiple Bootstrap 5 themes** — default, dark, and minimal; add your own with two SCSS files
- **PHPMailer integration** — SMTP email on add/edit events, configured via `.env`
- **CI4 Shield authentication** — official CI4 auth library for the generated app and the UI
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
# Edit .env — set database credentials, ignitegen.adminKey, and mail settings

# 5. Generate the CI4 encryption key
php spark key:generate

# 6. Set up CI4 Shield (authentication)
php spark shield:setup
php spark migrate

# 7. Point your web server document root to: public/
```

---

## Generating Code

1. Open `http://yourapp.com/ignitegen` in your browser.
2. Enter your admin key (set in `.env` as `ignitegen.adminKey`).
3. Go to **Generate**, select your tables and page types, and click **Generate**.
4. Files are written to the `generated/` directory.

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
```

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
