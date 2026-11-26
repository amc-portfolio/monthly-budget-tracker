# Livewire 4 Setup — Start to Finish

This guide explains how Livewire is installed and used in `D:\monthly-budget-tracker`. The app uses **Laravel 13**, **Livewire 4**, class-based components, SQLite, a Blade wrapper page, and a separate Blade partial for its credits modal.

## 1. Requirements

- PHP 8.3 or later for Laravel 13.
- Composer.
- A Laravel 13 project with its `.env` configured and database migrations applied.
- Laragon is the preferred local PHP environment on this machine.
- Node/npm is optional for Livewire itself. Use it only when compiling Vite frontend assets.

From PowerShell, if `php` is not recognized, add the Laragon PHP **directory** to the current PATH:

```powershell
$env:Path = "C:\laragon\bin\php\php-8.4.12-nts-Win32-vs17-x64;" + $env:Path
php -v
composer --version
```

Then go to the app root:

```powershell
cd D:\monthly-budget-tracker
```

If this is a fresh Laravel project rather than the existing app, create it first:

```powershell
composer create-project laravel/laravel:^13.0 D:\monthly-budget-tracker --prefer-dist
cd D:\monthly-budget-tracker
Copy-Item .env.example .env
php artisan key:generate
```

## 2. Install Livewire with Composer

```powershell
composer require livewire/livewire:^4.0
```

Composer's Laravel package discovery registers Livewire automatically. Confirm the installed package if needed:

```powershell
composer show livewire/livewire
```

No manual JavaScript package is required for Livewire's reactive requests. Livewire serves its own browser assets.

## 3. Choose a component format

Livewire 4's default generator creates a single-file component. This app prefers a traditional PHP class and a separate Blade view, so pass `--class` explicitly:

```powershell
php artisan make:livewire BudgetTracker --class
```

For a class-based component this generates:

```text
app/Livewire/BudgetTracker.php
resources/views/livewire/budget-tracker.blade.php
```

The class extends `Livewire\Component`. Its `render()` method chooses the Blade view for the component; it does **not** assign the browser URL.

If you want class-based components to be the default for future `make:livewire` commands, publish Livewire's config if not already present and set its make type to `class`. Otherwise, using `--class` each time is explicit and simple.

## 4. Put Livewire in the page layout

The app layout should include Livewire's styles in `<head>` and scripts before `</body>`:

```blade
<head>
    @livewireStyles
</head>
<body>
    @yield('content')
    @livewireScripts
</body>
```

The current layout is `resources/views/layouts/app.blade.php`.

## 5. Add a wrapper view and register the URL

A common pattern is to use a normal Blade page as a wrapper and embed the component in it.

`resources/views/dashboard.blade.php`:

```blade
@extends('layouts.app')

@section('content')
    <main>
        <livewire:budget-tracker />
    </main>
@endsection
```

`routes/web.php`:

```php
use Illuminate\Support\Facades\Route;

Route::view('/', 'dashboard')->name('dashboard');
```

To make that page available at `/dashboard`, register that URI instead:

```php
Route::view('/dashboard', 'dashboard')->name('dashboard');
```

Routes are registered in Laravel's route files. A component's `render()` method is not a route declaration, and Symfony's `#[Route]` attribute is not auto-discovered by Laravel's standard router.

### Full-page component alternative

A class-based Livewire component can also be the route action, similar to a controller:

```php
use App\Livewire\BudgetTracker;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', BudgetTracker::class)->name('dashboard');
```

A directly routed component needs an appropriate full-page layout. The wrapper-view pattern above fits this app's current layout, which uses `@yield('content')`.

## 6. Add state, actions, validation, and data

Public properties represent component state. Bind form controls to those properties in Blade, and implement actions as public methods on the component class.

Example class outline:

```php
namespace App\Livewire;

use Livewire\Component;

class BudgetTracker extends Component
{
    public string $filterMonth = '';
    public bool $showCreditsModal = false;

    public function mount(): void
    {
        $this->filterMonth = now()->format('Y-m');
    }

    public function openCreditsModal(): void
    {
        $this->showCreditsModal = true;
    }

    public function closeCreditsModal(): void
    {
        $this->showCreditsModal = false;
    }

    public function render()
    {
        return view('livewire.budget-tracker');
    }
}
```

Bind a month filter so it updates the Livewire component as the user changes it:

```blade
<input type="month" wire:model.live="filterMonth">
```

For database-backed forms, validate all submitted values in the Livewire action before creating or updating Eloquent records. Client-side `required`, `min`, and `step` attributes improve usability but do not replace server-side validation.

## 7. Keep modal markup in a separate Blade partial

Generate a view for the modal partial:

```powershell
php artisan make:view livewire.partials.credits-modal
```

This creates `resources/views/livewire/partials/credits-modal.blade.php`. Include it from the main component template and pass the data it needs explicitly:

```blade
@include('livewire.partials.credits-modal', [
    'showCreditsModal' => $showCreditsModal,
    'selectedMonthLabel' => $selectedMonthLabel,
    'credits' => $credits,
    'creditsDueThisMonth' => $creditsDueThisMonth,
])
```

In the partial, render only when open, and scope rows to the already-filtered credits collection:

```blade
@if ($showCreditsModal)
    <div class="modal-backdrop" wire:click="closeCreditsModal">
        <section role="dialog" aria-modal="true" wire:click.stop>
            <h2>Credits due in {{ $selectedMonthLabel }}</h2>
            {{-- List $credits and show $creditsDueThisMonth --}}
            <button type="button" wire:click="closeCreditsModal">Close</button>
        </section>
    </div>
@endif
```

The backdrop closes on click; `wire:click.stop` prevents clicks inside the dialog from closing it. Add an Escape-key handler and a visible close button for keyboard and accessibility support. Keep modal styling in the app's shared stylesheet/layout instead of duplicating it in multiple templates.

For this app, the partial is:

```text
resources/views/livewire/partials/credits-modal.blade.php
```

The "View details" button on the Credits Due summary card calls `openCreditsModal`; the modal lists credits for the selected month only.

## 8. Front-end build tools (optional)

Livewire does not require npm for its core component behavior. The current app uses inline CSS, so it can run without installing Node packages.

If you add or edit Vite-managed CSS/JavaScript, install and run Vite:

```powershell
npm install
npm run dev
```

Keep the Vite process running in one terminal and Laravel's server in another. For a production build:

```powershell
npm run build
```

## 9. Test Livewire components

Generate a feature test if needed:

```powershell
php artisan make:test BudgetTrackerTest
```

Use `RefreshDatabase` for tests that render components querying Eloquent models; the project's test environment uses an in-memory SQLite database.

Example Livewire test pattern:

```php
use App\Livewire\BudgetTracker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

class BudgetTrackerTest extends TestCase
{
    use RefreshDatabase;

    public function test_filter_and_modal(): void
    {
        Livewire::test(BudgetTracker::class)
            ->assertSet('filterMonth', now()->format('Y-m'))
            ->call('openCreditsModal')
            ->assertSet('showCreditsModal', true)
            ->call('closeCreditsModal')
            ->assertSet('showCreditsModal', false);
    }
}
```

Run the suite:

```powershell
php artisan test
```

Test both the default month and a different month, ensure unrelated-month records are absent, and verify the modal opens, shows only the selected month's records, and closes.

## 10. Run the app

```powershell
php artisan migrate
php artisan serve
```

Open <http://127.0.0.1:8000>. In a local single-user app this is suitable for local development; add authentication and authorization before exposing personal-finance data to a network.

## Troubleshooting

- **`php` is not recognized:** use a Laragon terminal or add the Laragon PHP directory to PATH, then restart PowerShell/VS Code.
- **Component not found:** check the class namespace (`App\Livewire`), class name, and the matching `<livewire:budget-tracker />` tag.
- **Blank or missing Livewire behavior:** verify `@livewireStyles` / `@livewireScripts` are in the layout and browser console/network requests show no errors.
- **Database table missing in a test:** use `RefreshDatabase` in the database-backed feature test.
- **Route not found:** check `routes/web.php`, then inspect routes with `php artisan route:list`.
- **Only changed a PHP model?** No migration is required unless the database schema changed. For schema changes, create a new migration and run `php artisan migrate`.
