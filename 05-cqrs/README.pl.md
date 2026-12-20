[English](README.md) | **Polski**

# 05. CQRS (Command Query Responsibility Segregation)

Z posta, sekcja „Kiedy dołożyć więcej”: CQRS warto dołożyć, **gdy odczyty bardzo różnią się
od zapisów**. Zapis idzie przez agregaty, a odczyt (listy, raporty, wyszukiwanie) przez proste
zapytania SQL albo osobne widoki.

## Czym jest CQRS

Zasada pochodzi od Bertranda Meyera (CQS: metoda albo zmienia stan, albo zwraca dane),
a Greg Young przeniósł ją na poziom architektury: **osobny model do zapisu i osobny do odczytu**.

```
                 ┌──────────── strona zapisu (Command) ────────────┐
POST/PATCH  →    Command  →  CommandBus  →  Handler  →  agregat Order  →  tabela orders
                                                │
                                                └─ zdarzenia domenowe (OrderPlaced, OrderShipped)
                                                          │
                                                          ▼
                                                   OrderSummaryProjector
                                                          │
                 ┌──────────── strona odczytu (Query) ────┼─────────┐
GET         →    Query  →  QueryBus  →  Handler  →  SQL na order_summaries (widok „pod ekran”)
```

- **Komendy** (`PlaceOrder`, `ShipOrder`) zmieniają stan i nic nie zwracają poza ewentualnym id.
  Przechodzą przez agregat, który pilnuje reguł.
- **Zapytania** (`ListCustomerOrders`, `GetOrderDetails`) tylko czytają. Nie dotykają agregatu,
  nie ładują modeli Eloquenta, zwracają proste DTO.
- **Read model** (`order_summaries`) jest zdenormalizowany pod konkretne ekrany: ma już policzoną
  sumę, liczbę pozycji i nazwę klienta. Aktualizuje go projektor na podstawie zdarzeń.

## Struktura

```
src/Orders/
  Write/                    ← model zapisu
    Domain/Order.php        ← agregat z regułami
    Command/                ← komendy i ich handlery
    Infrastructure/
  Read/                     ← model odczytu
    Query/                  ← zapytania, handlery, DTO wyników
    Projection/OrderSummaryProjector.php
  Bus/                      ← proste CommandBus i QueryBus na kontenerze Laravela
  Http/                     ← osobne kontrolery dla komend i zapytań
```

## Na co zwrócić uwagę

- **Spójność ostateczna (eventual consistency).** Jeśli projektor działa w kolejce, read model
  może być przez chwilę nieaktualny. Tu projektor działa synchronicznie, więc tego nie widać,
  ale wystarczy dodać `ShouldQueue`, żeby to się zmieniło. Interfejs musi to uwzględniać.
- **Read model można zawsze odbudować** ze stanu zapisu (`php artisan orders:rebuild-read-model`).
- **CQRS nie wymaga Event Sourcingu ani dwóch baz.** Tu obie strony używają tej samej bazy,
  różnią się tylko modelem. Event Sourcing to osobny projekt: `../06-event-sourcing`.

## Kiedy warto

Gdy ekrany potrzebują danych w zupełnie innym kształcie niż model zapisu (raporty, dashboardy,
wyszukiwarki), gdy odczytów jest dużo więcej niż zapisów albo gdy zapytania przez ORM i agregaty
stają się wolne i skomplikowane. Przy prostym CRUD-zie to niepotrzebna komplikacja.

## Jak uruchomić

To jest **szkielet**: zawiera tylko pliki, które pokazują architekturę, bez całego
szkieletu Laravela (`config/`, `public/`, `storage/` itd.). Najprościej:

```bash
composer create-project laravel/laravel demo
cd demo
php artisan install:api          # dodaje routes/api.php i Sanctum
# skopiuj do demo/ pliki z tego katalogu (nadpisz composer.json albo scal sekcje autoload)
composer dump-autoload
php artisan migrate
php artisan test
```
