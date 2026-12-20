**English** | [Polski](README.pl.md)

# 05. CQRS (Command Query Responsibility Segregation)

From the post, "When to add more": CQRS is worth adding **when reads differ a lot from writes**.
Writes go through aggregates, and reads (lists, reports, search) go through plain SQL queries
or separate views.

## What is CQRS

The principle comes from Bertrand Meyer (CQS: a method either changes state or returns data),
and Greg Young lifted it to the architecture level: **a separate model for writing and a separate
one for reading**.

```
                 ┌───────────── write side (Command) ──────────────┐
POST/PATCH  →    Command  →  CommandBus  →  Handler  →  Order aggregate  →  orders table
                                                │
                                                └─ domain events (OrderPlaced, OrderShipped)
                                                          │
                                                          ▼
                                                   OrderSummaryProjector
                                                          │
                 ┌───────────── read side (Query) ────────┼─────────┐
GET         →    Query  →  QueryBus  →  Handler  →  SQL on order_summaries (a view shaped for the screen)
```

- **Commands** (`PlaceOrder`, `ShipOrder`) change state and return nothing except, at most, an id.
  They go through the aggregate, which enforces the rules.
- **Queries** (`ListCustomerOrders`, `GetOrderDetails`) only read. They do not touch the aggregate,
  do not load Eloquent models, and return simple DTOs.
- **The read model** (`order_summaries`) is denormalized for specific screens: the total, the number
  of items and the customer name are already computed. A projector keeps it up to date from events.

## Structure

```
src/Orders/
  Write/                    ← the write model
    Domain/Order.php        ← the aggregate with the rules
    Command/                ← commands and their handlers
    Infrastructure/
  Read/                     ← the read model
    Query/                  ← queries, handlers, result DTOs
    Projection/OrderSummaryProjector.php
  Bus/                      ← a simple CommandBus and QueryBus on top of Laravel's container
  Http/                     ← separate controllers for commands and queries
```

## Things to notice

- **Eventual consistency.** If the projector runs on a queue, the read model can be stale for
  a moment. Here the projector runs synchronously, so you will not see it, but adding `ShouldQueue`
  changes that. The user interface has to account for it.
- **The read model can always be rebuilt** from the write side (`php artisan orders:rebuild-read-model`).
- **CQRS does not require Event Sourcing or two databases.** Here both sides use the same database
  and differ only in the model. Event Sourcing is a separate project: `../06-event-sourcing`.

## When it pays off

When screens need data in a very different shape than the write model (reports, dashboards,
search), when there are far more reads than writes, or when queries through the ORM and aggregates
become slow and complicated. In a simple CRUD it is unnecessary complexity.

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
