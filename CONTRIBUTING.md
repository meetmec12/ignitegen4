# Contributing to IgniteGen 4

Thank you for your interest in contributing.

## Before You Start

Open an issue to discuss the change before writing code. This avoids duplicated effort and ensures the change fits the project's direction.

## Development Setup

```bash
git clone https://github.com/meetmec12/ignitegen4.git
cd ignitegen4
composer install
npm install
cp .env.example .env
# Configure .env then:
php spark key:generate --force
php spark migrate --all
php spark shield:user create
npm run dev
```

Shield is pre-configured in the repository (`app/Config/Auth*.php` are
tracked), so no `shield:setup` step is needed and running it would rewrite
tracked files.

## Branches

| Branch | Purpose |
|---|---|
| `main` | Stable releases |
| `develop` | Active development |
| `feature/*` | New features |
| `fix/*` | Bug fixes |

Submit pull requests against `develop`.

## Code Standards

- PHP: follow [PSR-12](https://www.php-fig.org/psr/psr-12/).
- Run `vendor/bin/phpcs` before committing.
- Write tests for new generator features under `tests/`.

## Commit Messages

Use the format: `type: short description`

Types: `feat`, `fix`, `docs`, `style`, `refactor`, `test`, `chore`

Example: `feat: add FK dropdown support to ViewGenerator`

## Tests

```bash
vendor/bin/phpunit
```

All tests must pass before a pull request is merged.
