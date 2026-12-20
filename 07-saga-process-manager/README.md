**English** | [Polski](README.pl.md)

# 07. Saga / Process Manager

From the post: a saga or a process manager helps **with processes that span time or several
aggregates or modules**, e.g. an order, a payment, a stock reservation and shipping.

## What is a saga

A single database transaction cannot cover several modules (let alone several services).
A saga splits the process into **steps with local transactions**. Each step has a
**compensating action** that undoes its effects if a later step fails.

There are two styles:

- **Choreography:** modules react to each other's events, with no central coordinator.
  That is how the `OrderPlaced → invoice` flow works in `../03-modular-monolith`. Simple with 2–3 steps,
  but in longer processes it is hard to see where the process is and who does what.
- **Orchestration (Process Manager):** one object knows the whole process, remembers its state, reacts
  to events and sends the next commands. **This project shows this style.**

## The process in this project

```
OrderPlaced ──► ReserveStock ──► StockReserved ──► CapturePayment ──► PaymentCaptured ──► ShipOrder ──► OrderShipped ✔
                     │                                   │
                     ▼                                   ▼
               StockUnavailable                    PaymentFailed
                     │                                   │
                     ▼                                   ▼
               CancelOrder ✘                     ReleaseStock (compensation) → CancelOrder ✘

No answer within 30 minutes at any step → timeout → compensation of the completed steps.
```

| File | What it shows |
|---|---|
| `src/Fulfillment/OrderFulfillmentProcess.php` | **the Process Manager**: a state machine that decides the next step and the compensation |
| `src/Fulfillment/ProcessState.php` | the process states (an enum) |
| `src/Fulfillment/OrderFulfillmentHandler.php` | connects module events to the process, saves its state and sends commands |
| `src/Fulfillment/ProcessRepository.php` | the durable process state in the `order_fulfillment_processes` table |
| `src/Fulfillment/Console/ExpireStaleProcessesCommand.php` | timeout handling (run by the scheduler) |
| `src/Shared/ContainerCommandBus.php` | a simple command bus: command → the module that executes it |
| `src/Inventory`, `src/Payments`, `src/Shipping`, `src/Sales` | simplified modules: they accept commands and publish events |

## Things to notice

- **The process state is durable.** A process can last minutes or days, and the server may restart
  in the meantime. That is why the state is in the database, not in memory.
- **Idempotency.** Queued events can arrive twice or out of order. The process manager ignores events
  that do not match its current state (`isExpected()`).
- **Compensation is not a rollback.** Money taken from a card cannot be "deleted" from the database,
  it has to be refunded. A stock reservation has to be actively released.
- **The process logic does not touch Laravel.** `OrderFulfillmentProcess` returns a list of commands
  to send, so it can be unit tested (`tests/Unit/OrderFulfillmentProcessTest.php`).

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
