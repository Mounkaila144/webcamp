# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project

Laravel 13 skeleton on PHP 8.3+. Frontend toolchain is Vite 8 + Tailwind CSS 4 (`@tailwindcss/vite`, no `tailwind.config.js` — Tailwind 4 reads config from CSS). Default DB is SQLite (`database/database.sqlite`). The codebase is essentially the unmodified Laravel starter (one `User` model, `welcome` view, single `/` route) — most "where does X live?" questions are answered by Laravel conventions, not by anything project-specific yet.

## Commands

Composer scripts wrap the common workflows:

```bash
composer dev      # Runs server + queue:listen + pail (logs) + vite concurrently
composer test     # Runs `artisan config:clear` then `artisan test`
composer setup    # Fresh install: install, copy .env, key:generate, migrate, npm install + build
```

Direct equivalents when you need finer control:

```bash
php artisan serve
php artisan queue:listen --tries=1 --timeout=0
php artisan pail            # tail logs
npm run dev                 # vite dev server
npm run build               # vite production build
```

Tests, lint, single test:

```bash
php artisan test                                  # all tests (PHPUnit 12)
php artisan test --filter=ExampleTest             # single test class
php artisan test tests/Feature/ExampleTest.php    # single file
php artisan test --testsuite=Unit                 # one suite (Unit | Feature)
vendor/bin/pint                                   # format (Laravel Pint)
vendor/bin/pint --test                            # check formatting without writing
```

Migrations / DB:

```bash
php artisan migrate
php artisan migrate:fresh --seed
php artisan tinker
```

The `phpunit.xml` forces `DB_CONNECTION=sqlite` with `DB_DATABASE=:memory:` for tests, so tests do not touch `database/database.sqlite`.

## Architecture notes

- **Bootstrap:** `bootstrap/app.php` is the Laravel 11+ style application configuration entry point. Middleware, exception handling, and routing are wired here via `Application::configure()->withRouting()->withMiddleware()->withExceptions()`. There is **no** `app/Http/Kernel.php` — register middleware in `bootstrap/app.php` instead.
- **Routing:** Only `routes/web.php` and `routes/console.php` are wired (no `routes/api.php` by default). A health endpoint is exposed at `/up`.
- **Models use PHP 8 attributes:** `app/Models/User.php` uses `#[Fillable([...])]` and `#[Hidden([...])]` attributes from `Illuminate\Database\Eloquent\Attributes` instead of `protected $fillable` / `protected $hidden` arrays. Follow the same style for new models.
- **Service providers:** Auto-registered via `bootstrap/providers.php`. Add new providers there.
- **Frontend entry points:** `resources/css/app.css` and `resources/js/app.js`, declared in `vite.config.js`. Reference assets in Blade with `@vite(['resources/css/app.css', 'resources/js/app.js'])`.

## BMad workflow framework

This repo has the BMad framework installed (`_bmad/`, `_bmad-output/`, plus 50+ `bmad-*` skills under `.claude/skills/`). BMad provides agent personas (Mary/Analyst, John/PM, Winston/Architect, Sally/UX, Amelia/Dev, Paige/TechWriter) and structured workflows for PRD → architecture → epics/stories → implementation.

- Planning artifacts go to `_bmad-output/planning-artifacts/`
- Implementation artifacts go to `_bmad-output/implementation-artifacts/`
- Project knowledge docs live in `docs/`
- `_bmad/config.toml` is installer-managed — to override settings durably, edit `_bmad/custom/config.toml` (team) or `_bmad/custom/config.user.toml` (personal/gitignored).

When the user invokes a `bmad-*` skill or asks to "talk to" one of the named agents, route through the corresponding skill rather than improvising.