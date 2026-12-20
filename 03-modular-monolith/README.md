**English** | [Polski](README.pl.md)

# 03. A modular monolith

Case 2 from the post: one Laravel application, deployed as a whole, but split into modules
by business area. Each module is a **bounded context** with its own model, its own tables and a
**public API**. Everything else in the module is internal.

## What is a modular monolith

A single deployable application whose code is divided into **independent modules along business
boundaries** (e.g. `Sales`, `Billing`, `Inventory`). It combines the simple deployment of a monolith
with the clear boundaries usually associated with microservices, without network calls and
distributed transactions.

## Structure

```
src/
  Sales/                  ← orders
    Api/                  ← public contracts: SalesFacade, DTOs, events (OrderPlaced)
    Application/          ← use cases, listeners for other modules' events
    Domain/               ← the order model (simple here)
    Infrastructure/       ← Eloquent, HTTP, registering the module in Laravel
  Billing/                ← invoices
    Api/                  ← BillingFacade, IssueInvoiceRequest, InvoiceId, InvoicePaid
    Application/
    Domain/
    Infrastructure/
  Dictionaries/           ← a simple CRUD module, no domain layers
    Api/
    Currency.php
    DictionariesServiceProvider.php
    ...
app/                      ← only the Laravel "shell": bootstrapping, registering modules
deptrac.yaml              ← automatic checks of module boundaries
tests/Architecture/       ← the same check as a PHPUnit test
```

## How modules communicate

1. **Synchronously, through a public API.** Before accepting an order, `Sales` asks
   `Dictionaries\Api\DictionariesFacade` whether the currency is supported.
2. **Asynchronously, through integration events.** `Sales` publishes `Sales\Api\Event\OrderPlaced`.
   `Billing` reacts (`IssueInvoiceWhenOrderPlaced`) and issues an invoice. When the invoice is paid,
   `Billing` publishes `InvoicePaid` and `Sales` marks the order as paid.

`Sales` knows nothing about invoices, and `Billing` never looks into the `Sales` tables. Events carry
**simple types**, because they are a contract between modules, not a part of the model.

At first the events go through Laravel's built-in dispatcher (in-process). The listeners implement
`ShouldQueue`, so configuring a queue is enough to make them asynchronous. Later they can be moved to
a message broker without changing the contracts.

## Each module owns its data

Each module has its own migrations and table prefix (`sales_`, `billing_`, `dictionaries_`).
**No joins between modules.** If `Billing` needs order data, it gets it in the event or asks
through the API.

## Each module can have a different architecture

- `Dictionaries` is a plain CRUD: an Eloquent model and a controller (as in `../01-layered-crud`).
- `Sales` and `Billing` are split into `Application`, `Domain` and `Infrastructure`.
  If the sales domain grew, `Sales` could be rebuilt as a hexagonal architecture
  (see `../04-hexagonal-ddd`) without touching other modules, as long as its `Api/` stays the same.

## Guarding the boundaries

```bash
composer install
vendor/bin/deptrac analyse          # in CI
vendor/bin/phpunit --bootstrap vendor/autoload.php --no-configuration tests/Architecture
```

`deptrac.yaml` lets modules use each other **only through `Api/`**. Plain `use` imports are checked
too, not only actual usages. `tests/Architecture/ModuleBoundariesTest.php` does the same without
extra tools: it scans the imports in `src/` and reports every import from the inside of another module.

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
