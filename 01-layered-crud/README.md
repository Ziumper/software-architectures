**English** | [Polski](README.pl.md)

# 01. A CRUD in a layered architecture (Layered, N-tier)

Case 1 from the post: a simple dictionary of product categories. There are hardly any business
rules, they end at validation.

## What is a layered architecture

The oldest and best-known architecture. Code is split **by technical responsibility** into layers
stacked on top of each other: presentation, business logic and data access. Each layer uses only
the layer below it. You always know where to look for things, and the framework (Laravel here)
suggests this split out of the box.

The downsides show up as complexity grows: one feature change touches every layer, services grow
into "bags" of logic, and business logic depends on the database (the layer below).

## When to use it

Simple data management: dictionaries, admin panels, product catalogues, settings.
The application mostly stores and reads data, and the logic ends at validation.

## Structure

```
Controller  →  Service  →  Repository (Eloquent)  →  database
```

| Layer | File | Responsibility |
|---|---|---|
| Presentation | `app/Http/Controllers/CategoryController.php` | HTTP: input, status code, JSON |
| Input validation | `app/Http/Requests/StoreCategoryRequest.php` | validation rules (the framework does the rest) |
| Logic | `app/Services/CategoryService.php` | simple logic, e.g. generating a slug |
| Data access | `app/Repositories/CategoryRepository.php` | Eloquent queries in one place |
| Model | `app/Models/Category.php` | the ORM entity, which is also the data model |

Things to notice:

- **The ORM entity is the model.** There is no separate domain model and no mapping between layers.
- **The framework does most of the work:** routing, validation (`FormRequest`), serialization (`JsonResource`), ORM.
- **Dependencies go one way:** the controller knows the service, the service knows the repository. Never the other way round.
- In code this simple the repository is optional. You could call Eloquent directly from the service.
  I kept it to make the layers clearly visible.

A warning sign from the post: if `CategoryService` starts collecting `if`s with business rules
(states, exceptions to rules), it is time to move this area to a richer model
(see `../04-hexagonal-ddd`).

## How to run

This is a **skeleton**: it contains only the files that show the architecture, without the rest
of a Laravel application (`config/`, `public/`, `storage/` etc.). The simplest way:

```bash
composer create-project laravel/laravel demo
cd demo
php artisan install:api          # adds routes/api.php and Sanctum
# copy the files from this directory into demo/ (replace composer.json or merge the autoload sections)
composer dump-autoload
php artisan migrate
php artisan test
```
