**English** | [Polski](README.pl.md)

# Software architectures: example projects in PHP + Laravel

Example projects for the blog post
["Which architecture to choose? CRUD, a modular monolith module and a complex domain"](https://ziumper.github.io/blog/2026/software-architecture-crud-module-complex-domain/)
([Polish version](https://ziumper.github.io/pl/blog/2026/software-architecture-crud-module-complex-domain/)).
Each directory shows one concept from the post on the same online shop example (categories,
orders, invoices), so the approaches are easy to compare.

> These are **skeletons for reading**, not finished applications. They contain only the files that
> show the architecture. Each project's README explains how to run it inside a fresh Laravel app.

| Project | Concept | Case from the post | What you will see |
|---|---|---|---|
| [`01-layered-crud`](01-layered-crud/) | Layered architecture | 1: CRUD | Controller → Service → Repository → Eloquent |
| [`02-crud-vertical-slice`](02-crud-vertical-slice/) | Vertical Slice | 1: CRUD | the same CRUD split by use case |
| [`03-modular-monolith`](03-modular-monolith/) | Modular monolith, bounded context, integration events | 2: module | Sales, Billing and Dictionaries modules with public APIs, Deptrac and a boundary test |
| [`04-hexagonal-ddd`](04-hexagonal-ddd/) | Hexagonal (Ports & Adapters) + tactical DDD | 3: complex domain | the `Order` aggregate, `Money`, ports and adapters, an anemic model for comparison |
| [`05-cqrs`](05-cqrs/) | CQRS | "When to add more" | a separate write model (aggregate) and read model (SQL projection) |
| [`06-event-sourcing`](06-event-sourcing/) | Event Sourcing | "When to add more" | an event store, rebuilding state from events, projections, time travel |
| [`07-saga-process-manager`](07-saga-process-manager/) | Saga / Process Manager | "When to add more" | order → stock → payment → shipping with compensation |

## How to read it

1. Start with `01` and `02`: the same problem, two ways to organize the code.
2. `03` shows that modules in one system can use different architectures
   (Dictionaries is a CRUD, Sales and Billing have layers).
3. `04` is a model with real rules. Compare `src/Sales/Domain/Order.php`
   with `examples/Anemic/`.
4. `05`–`07` are additions you introduce only when you have a specific reason.

The main idea of the post: **choose the architecture to match the complexity and the pace of change
of each area**, instead of using one approach everywhere.

## Requirements

PHP 8.3+, Composer and Laravel 12. The domain tests in `04`, `06` and `07` need neither the framework
nor a database.

## Tests and boundary checks

```bash
cd 04-hexagonal-ddd
composer install
vendor/bin/phpunit --bootstrap vendor/autoload.php --no-configuration tests/Unit   # framework-free tests
vendor/bin/deptrac analyse                                                       # dependency rules (03 and 04)
```
