<p align="center">
  <a href="https://github.com/your-username/your-repo"><img src="https://img.shields.io/github/actions/workflow/status/your-username/your-repo/ci.yml?branch=main" alt="Build Status"></a>
  <a href="https://github.com/your-username/your-repo"><img src="https://img.shields.io/github/workflow/status/your-username/your-repo/Tests?label=tests&logo=github" alt="Tests"></a>
  <a href="https://opensource.org/licenses/MIT"><img src="https://img.shields.io/badge/license-MIT-brightgreen.svg" alt="License"></a>
</p>

# Laravel Tasks & Projects App ✅

**Short summary:** A small Laravel 12 (PHP ^8.2) application that implements Projects and Tasks with authentication, policies, factories, seeders, and test coverage.

---

## Table of Contents
- 🔧 Requirements
- 🚀 Quick start
- 🛠 Common commands
- 🧪 Tests
- 🔒 Security
- 🧩 Project structure
- 📋 Environment variables (hints)
- 📝 Notes
- 📜 License

---

## 🔧 Requirements
- PHP ^8.2
- Composer
- Node.js & npm
- A database (SQLite recommended for local dev; other DBs supported)

---

## 🚀 Quick start
1. Clone and enter the repo:

```bash
git clone <repo-url> && cd laravel
```

2. Install PHP dependencies:

```bash
composer install
```

3. Copy environment and generate key:

```bash
cp .env.example .env
php artisan key:generate
```

4. Prepare database:
- For SQLite (recommended local dev):

```bash
touch database/database.sqlite
# set DB_CONNECTION=sqlite in .env
php artisan migrate --seed
```

- For MySQL/Postgres: configure `.env` then:

```bash
php artisan migrate --seed
```

5. Install JS dependencies & run asset build/dev:

```bash
npm install
npm run dev      # development (Vite)
npm run build    # production build
```

6. Start app:

```bash
php artisan serve
```

> Tip: `composer setup` runs many of the steps above (install deps, create `.env`, generate key, migrate, npm install, build).

---

## 🛠 Common commands
- Composer scripts:
  - `composer setup` — full local setup
  - `composer dev` — start development environment (concurrently runs server, queue, logs, vite)
  - `composer test` — runs the test suite
- NPM scripts:
  - `npm run dev` — run Vite dev server
  - `npm run build` — production assets
- Lint / format:
  - `./vendor/bin/pint` (if installed by dev dependencies)

---

## 🧪 Testing
- Run the test suite:

```bash
composer test
# or
php artisan test
# or
./vendor/bin/phpunit
```

- Tests are located in `tests/Feature` and `tests/Unit`. Use factories in `database/factories` and seeders in `database/seeders`.

---

## 🔒 Security & dependency checks ✅
Follow the project's security guidance:
- Run Snyk or your preferred dependency/code scanner for new code and dependency changes.
- Address any findings before merging (the repository includes a "Snyk Security At Inception" policy).

---

## 🧩 Project structure (high level)
- `app/` — app code (Models, Controllers, Policies)
- `database/` — migrations, factories, seeders
- `resources/` — frontend assets (Tailwind, Vite)
- `routes/` — routing files (`web.php`, `auth.php`)
- `tests/` — test suites

Key features implemented:
- Projects & Tasks models + migrations
- Authorization policies
- Authentication scaffolded (Breeze)
- Tests for major behaviors

---

## 📋 Environment variables (hints)
Add or check these in your `.env` (the file already contains many defaults in `.env.example`):

- `APP_ENV=local`
- `APP_DEBUG=true`
- `APP_URL=http://localhost:8000`
- `DB_CONNECTION=sqlite` (or `mysql` / `pgsql`)
- `DB_DATABASE=database/database.sqlite` (for sqlite)
- `MAIL_MAILER=log`

> Tip: Use SQLite for quick local testing — it's file based and requires no external DB server.

---

## 📝 Notes
- This project uses Laravel 12 and Vite for asset building.
- **This project will still be updated when the developer is bored.** 😄

---

## 📜 License
This repository is licensed under **MIT** (see `composer.json`).

---

If you'd like, I can also:
- Replace the badge placeholders with your GitHub `owner/repo` values ✅
- Add a small `CONTRIBUTING.md` later (you asked to skip for now)
- Add example `.env.example` variable comments into the file

Tell me which badge links you'd like me to populate (owner/repo) or any other tweaks.
