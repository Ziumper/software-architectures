**English** | [Polski](README.pl.md)

# 04. Hexagonal architecture (Ports & Adapters) + tactical DDD

Case 3 from the post: **a complex business domain**. A sales module with an order that has states
and rules: an order cannot be empty, only a new order can be paid, the payment must match the total,
and currencies cannot be mixed.

## What is a hexagonal architecture

It was introduced by Alistair Cockburn. **The domain is in the middle, and the whole outside world
(HTTP, CLI, database, payment gateway, queue) connects to it through ports and adapters.**

- **A port** is an interface defined by the core of the application: what it needs (`OrderRepository`,
  `PaymentGateway`) or what it offers (use cases).
- **An adapter** implements a port for a specific technology: `EloquentOrderRepository`,
  `FakePaymentGateway`, an HTTP controller, an Artisan command.
- **Dependencies point inwards.** The domain imports nothing from Laravel.

Clean Architecture (Robert C. Martin) and Onion Architecture (Jeffrey Palermo) use different names
and numbers of rings, but the rule is the same: **dependencies point only towards the domain**.

```
Driving adapters        Infrastructure/Http/PayForOrderController, Infrastructure/Console/PayForOrderCommand
        ↓
Application layer       Application/PayForOrderHandler, PlaceOrderHandler (orchestration, no rules)
        ↓
Domain                  Domain/Order, Money, OrderLine, OrderStatus, events, exceptions
        ↑
Ports                   Domain/OrderRepository, Application/Port/PaymentGateway, Application/Port/EventPublisher
        ↑
Driven adapters         Infrastructure/Persistence/EloquentOrderRepository, Infrastructure/Payment/FakePaymentGateway,
                        Infrastructure/Events/LaravelEventPublisher
```

## Tactical DDD in this project

| Building block | Where | What it shows |
|---|---|---|
| Aggregate | `Domain/Order.php` | one consistency boundary that protects invariants; an invalid state cannot be reached |
| Value Object | `Domain/Money.php`, `OrderId.php`, `OrderLine.php` | immutable, compared by value, self-validating |
| Domain events | `Domain/Event/OrderPlaced.php`, `OrderPaid.php` | the aggregate records them, the handler publishes them after saving |
| Repository | `Domain/OrderRepository.php` (port) + `Infrastructure/Persistence/EloquentOrderRepository.php` (adapter) | the domain does not know where the data lives |
| Ubiquitous Language | `Order::pay()`, `Order::cancel()` | methods named in the business language, not `setStatus(3)` |

## Anemic vs rich model

For comparison, `examples/Anemic/` contains the same case as an anemic model: an entity with setters
and rules scattered across services. Two services there can pay for the same order twice.
In the rich model (`Domain/Order.php`) a second `pay()` throws `OrderCannotBePaidException`.

## Why Eloquent is not the domain model

Eloquent is Active Record: the model saves itself and has public attributes. That conflicts with
the rule that the domain does not depend on the infrastructure. So `Order` is a plain PHP class,
and `EloquentOrderRepository` maps it to `OrderRecord` (an Eloquent model) and back.
The cost is more mapping code. In return, the domain is tested without a database or a framework.

## Tests

- `tests/Unit/Domain/` are plain PHPUnit tests: no Laravel, no database
  (`vendor/bin/phpunit --bootstrap vendor/autoload.php --no-configuration tests/Unit`).
- `tests/Unit/Application/` tests the handler with in-memory adapters (`InMemoryOrderRepository`).
- `tests/Feature/` checks the HTTP and Eloquent adapters together with Laravel.
- `deptrac.yaml` enforces the direction of dependencies: Infrastructure → Application → Domain.

## When it pays off, and when it is overkill

It pays off when there are many rules, objects have states and transitions, and requirements change
often. In a simple CRUD (see `../01-layered-crud`) it means more files and mapping with no real benefit.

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
