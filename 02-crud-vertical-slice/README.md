**English** | [Polski](README.pl.md)

# 02. The same CRUD as vertical slices

The same category dictionary as in `../01-layered-crud`, organized differently.

## What is Vertical Slice

The architecture was described by Jimmy Bogard. Code is split **by feature (use case),
not by layer**. Instead of horizontal layers (`Controllers/`, `Services/`, `Repositories/`)
there are vertical "slices": each one contains everything a single operation needs,
that is the endpoint, validation, logic and database query.

The idea: **changes to a system usually affect one feature, not one layer**. So the code of one
feature should live together. Slices are independent of each other, so each one can be as simple
or as complex as it needs to be.

## When to use it

CRUDs and applications with many independent operations: admin panels, APIs, simple modules.
It also works well inside a module of a modular monolith. When one operation starts collecting
rules, you can add a domain model inside that slice without changing the rest.

## Structure

```
app/Features/Categories/
  CreateCategory/     ← POST   /api/categories
    CreateCategoryEndpoint.php
    CreateCategoryRequest.php
  ListCategories/     ← GET    /api/categories
    ListCategoriesEndpoint.php
  RenameCategory/     ← PATCH  /api/categories/{category}
    RenameCategoryEndpoint.php
    RenameCategoryRequest.php
  DeleteCategory/     ← DELETE /api/categories/{category}
    DeleteCategoryEndpoint.php
  Category.php        ← the Eloquent model shared by the whole feature
  routes.php          ← the feature's routes in one place
```

Compared with the layered architecture:

| | Layered (`01`) | Vertical Slice (`02`) |
|---|---|---|
| Split | `Controllers/`, `Services/`, `Repositories/` | `CreateCategory/`, `ListCategories/`, … |
| Changing one feature | touches several directories | usually one directory |
| Sharing | one service for all actions | each slice has its own code, only the model is shared |
| Adding a feature | new methods in several classes | a new directory |

Things to notice:

- **Each slice can have a different complexity.** `ListCategories` is a single query, and if
  `CreateCategory` grew, it could get its own handler and domain objects without affecting the rest.
- **Endpoints are single-action** (`__invoke`), so there are no ever-growing "bag" controllers.
- **Duplication between slices is accepted.** Repeating two lines is better than coupling
  independent features through a shared service.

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
