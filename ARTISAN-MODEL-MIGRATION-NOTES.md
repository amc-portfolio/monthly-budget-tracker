# Laravel Models & Migration Notes

Run these commands from a Laragon terminal in the project directory:

```bash
cd D:\monthly-budget-tracker
```

The app currently uses SQLite. Laravel will run migrations against the database configured in `.env`.

## Common workflow

| Scenario | Command | What it does |
| --- | --- | --- |
| Create a new model and its initial migration | `php artisan make:model Invoice -m` | Creates `app/Models/Invoice.php` and a migration file. Use the singular model name; Laravel expects the plural table name (`invoices`). |
| Create only a model | `php artisan make:model Invoice` | Use when the table already exists or you do not need a schema migration. |
| Create only a new table migration | `php artisan make:migration create_invoices_table --create=invoices` | Use when a model already exists or you want to manage the schema separately. |
| Add/change/drop columns on an existing table | `php artisan make:migration add_notes_to_invoices_table --table=invoices` | Creates a new migration to edit the existing table. Put the schema change in `up()` and its reversal in `down()`. |
| Apply pending migrations | `php artisan migrate` | Runs migration files that have not yet run. It does not inspect or update models. |
| See which migrations ran | `php artisan migrate:status` | Shows ran and pending migrations. |
| Undo the most recent migration batch | `php artisan migrate:rollback` | Runs the `down()` methods for the latest batch. Use carefully: this can remove schema/data. |
| Preview SQL without applying it | `php artisan migrate --pretend` | Prints the SQL Laravel would run. |

## Which workflow should I use?

### Adding a new entity/table

For example, adding a `Payment` model and `payments` table:

```bash
php artisan make:model Payment -m
```

Edit the generated migration, then apply it:

```bash
php artisan migrate
```

### Changing a model only

If you only changed PHP behavior—such as casts, relationships, accessors, or methods—edit the model file. **No migration is needed** unless the database columns or indexes also need to change.

### Changing the database structure

If you add a column to `budgets`, create a new migration:

```bash
php artisan make:migration add_notes_to_budgets_table --table=budgets
```

Edit its `up()` and `down()` methods, then run:

```bash
php artisan migrate
```

A migration that has already run is not automatically rerun when you edit its file. Create a new migration for later schema changes so existing databases can upgrade safely.

## Existing models in this app

`Budget` and `Credit` models and their initial migrations already exist. To change their database schema, create a new migration for the relevant table; do not run `make:model` again just to change the existing model.

## Destructive reset warning

```bash
php artisan migrate:fresh
```

This drops **all tables** and recreates them. It deletes the app's saved budget and credit data. Use only when you intentionally want to reset a disposable development database; do not use it as the normal way to apply schema changes.
