# Build Commands for Monthly Budget & Credit Tracker

This guide collects the setup, generation, build, and run commands for the app in `D:\monthly-budget-tracker`. Commands are written for **PowerShell in a Laragon terminal**.

> If PowerShell says `php` is not recognized, add Laragon's PHP **folder** to the current session's PATH, then reopen the terminal:
>
> ```powershell
> $env:Path = "C:\laragon\bin\php\php-8.4.12-nts-Win32-vs17-x64;" + $env:Path
> php -v
> composer --version
> ```
>
> If Laragon has a different PHP version folder, use that folder instead. A permanent PATH entry should be the directory, not `php.exe`.

## 1. Create a new Laravel project

Use this only when creating a **new** copy; do not run it over the existing project directory:

```powershell
composer create-project laravel/laravel:^13.0 D:\monthly-budget-tracker --prefer-dist
cd D:\monthly-budget-tracker
```

If you already have the project files and are restoring dependencies from `composer.lock`, use:

```powershell
cd D:\monthly-budget-tracker
composer install
```

## 2. Set up Laravel environment and SQLite

The starter app uses SQLite. Check that `.env` exists; if missing:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

Ensure `.env` has:

```dotenv
DB_CONNECTION=sqlite
```

Laravel's starter setup creates `database/database.sqlite`. If that file is missing, create it:

```powershell
if (-not (Test-Path database/database.sqlite)) { New-Item -ItemType File database/database.sqlite | Out-Null }
```

Apply the initial tables:

```powershell
php artisan migrate
```

For a **fresh clone**, the scaffold also defines an automation script:

```powershell
composer run setup
```

That script runs Composer setup, creates `.env` if needed, generates an app key, migrates, installs npm packages, and builds Vite assets. Use it only for a fresh setup; don't rerun it casually on an established app because it may regenerate the app key and run database migrations.

## 3. Install Livewire

```powershell
composer require livewire/livewire:^4.0
```

The detailed Livewire-specific guide is in [`LIVEWIRE-SETUP.md`](LIVEWIRE-SETUP.md).

## 4. Generate the app's models and migrations

These commands create a model and its initial migration:

```powershell
php artisan make:model Budget -m
php artisan make:model Credit -m
```

Edit the generated files under `database/migrations/` before running `php artisan migrate`:

- **budgets**: unique `month` date and decimal `amount`.
- **credits**: decimal `amount`, string `credit_from`, and date `due_date`.

The matching model files are under `app/Models/`. The app already has these models and migrations, so don't run these generators again in the existing project.

For a later schema change, generate a **new migration** instead of editing one that has already run:

```powershell
php artisan make:migration add_notes_to_budgets_table --table=budgets
php artisan migrate
```

See [`ARTISAN-MODEL-MIGRATION-NOTES.md`](ARTISAN-MODEL-MIGRATION-NOTES.md) for the model/migration scenarios and rollback warnings.

## 5. Generate Livewire components and views

Livewire 4 defaults to single-file components. This app uses the separate PHP class + Blade view format, so specify `--class`:

```powershell
php artisan make:livewire BudgetTracker --class
```

That creates `app/Livewire/BudgetTracker.php` and `resources/views/livewire/budget-tracker.blade.php`.

Create the page wrapper and modal partial (if they don't already exist):

```powershell
php artisan make:view dashboard
php artisan make:view livewire.partials.credits-modal
```

Register or edit routes manually in `routes/web.php`; there is no Artisan generator for an ordinary web route. The current wrapper-page pattern is:

```php
Route::view('/', 'dashboard')->name('dashboard');
```

The wrapper view includes `<livewire:budget-tracker />`; the component template includes the dedicated modal partial.

## 6. Front-end / npm commands

Livewire does not require a separate npm package for its reactive behavior. This app's page styling is inline, so **npm commands are not required to run this version**.

If you later use Laravel's Vite/Tailwind assets, install and run the frontend toolchain from the project root:

```powershell
npm install
npm run dev
```

Keep `npm run dev` running in a separate terminal while developing Vite assets. To build optimized assets:

```powershell
npm run build
```

`npm install` and Vite builds are optional for the current inline-styled page.

## 7. Tests and formatting

Generate a PHPUnit feature test if creating a new test file:

```powershell
php artisan make:test BudgetTrackerTest
```

Run tests and Laravel Pint:

```powershell
php artisan test
php vendor/bin/pint --test
```

To apply Pint formatting rather than just check it:

```powershell
php vendor/bin/pint
```

## 8. Run the app

```powershell
php artisan serve
```

Open <http://127.0.0.1:8000>. Stop the server with `Ctrl+C`.

## Useful checks

```powershell
php artisan route:list
php artisan migrate:status
php artisan about
```

Avoid `php artisan migrate:fresh` unless you intend to drop every table and erase saved budget/credit records. The SQLite data file is `database/database.sqlite`; back it up to keep your records.


## Test

`php vendor/bin/phpunit`	Run all tests
`php vendor/bin/phpunit` --testsuite=Unit	Run unit tests only
`php vendor/bin/phpunit` --testsuite=Feature	Run feature tests only
`php artisan test`	Run tests through Laravel's test runner
`php artisan test` --filter=BudgetTest	Run a specific test class or matching test
