**English** | [Polski](README.pl.md)

# 06. Event Sourcing

From the post: Event Sourcing is worth considering **when you need the full history of changes**:
an audit trail, rebuilding past state, or analysing how a result came about. It adds a lot of
complexity, so I do not use it by default.

## What is Event Sourcing

The classic approach stores the **current state** in the database (`status = 'paid'`), and the
history is lost with every `UPDATE`. In Event Sourcing **the source of truth is a sequence of events**:

```
stream: order-7f3a…
  v1  OrderPlaced        { customerId: c-1 }
  v2  OrderLineAdded     { sku: BOOK-1, quantity: 2, unitPriceInCents: 4 999 }
  v3  DiscountApplied    { code: WELCOME10, percent: 10 }
  v4  OrderPaid          { amountInCents: 8 998 }
```

The aggregate's state is the result of "replaying" the events in order (`apply…()`). Events are never
changed or deleted; new ones are only appended.

```
command → aggregate (rebuilt from events) → new events → Event Store (append-only)
                                                               │
                                                               ▼
                                                 projectors → read models (SQL)
```

## What is in the project

| File | What it shows |
|---|---|
| `src/Orders/Domain/Order.php` | the aggregate: business methods only **record** events, `apply…()` methods change state |
| `src/EventSourcing/AggregateRoot.php` | shared mechanics: `recordThat()`, `reconstituteFrom()`, version number |
| `src/EventSourcing/EventStore.php` | the event store port |
| `src/EventSourcing/DatabaseEventStore.php` | an adapter on the `event_store` table with **optimistic concurrency** (unique `stream_id + version`) |
| `src/EventSourcing/InMemoryEventStore.php` | an adapter for tests |
| `src/Orders/Projection/OrderHistoryProjector.php` | a read model with the change history, for auditing |
| `src/Orders/Projection/OrderTotalsProjector.php` | a read model with current totals, for lists |
| `src/Orders/Console/ReplayProjectionsCommand.php` | rebuilding read models by replaying all events |
| `src/Orders/Application/OrderStateAt.php` | "time travel": the state of an order at any moment |

## Things to notice

- **Events are a contract forever.** You cannot change an event once it is stored. Changing its schema
  requires versioning and upcasting (`EventSerializer` is the place to map old versions).
- **Read models are secondary.** You can drop them and rebuild them (`php artisan orders:replay`),
  even in a new shape, from the full history.
- **Concurrency.** Two parallel writes to the same stream end with a `ConcurrencyException`
  instead of a silent overwrite.
- **Snapshots** only help with long streams (hundreds of events). There are none here.
- In a real project consider a ready-made library, e.g. EventSauce or
  `spatie/laravel-event-sourcing`. Here the mechanics are hand-written so you can see them.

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
