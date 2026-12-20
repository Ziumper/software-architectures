[English](README.md) | **Polski**

# 03. Modularny monolit

Przypadek 2 z posta: jedna aplikacja Laravel, wdrażana jako całość, ale podzielona na moduły
według obszarów biznesowych. Każdy moduł to **bounded context** z własnym modelem, własnymi
tabelami i **publicznym API**. Reszta modułu jest wewnętrzna.

```
src/
  Sales/                  ← zamówienia
    Api/                  ← publiczne kontrakty: SalesFacade, DTO, zdarzenia (OrderPlaced)
    Application/          ← przypadki użycia, nasłuchiwanie cudzych zdarzeń
    Domain/               ← model zamówienia (tu prosty)
    Infrastructure/       ← Eloquent, HTTP, rejestracja modułu w Laravelu
  Billing/                ← faktury
    Api/                  ← BillingFacade, IssueInvoiceRequest, InvoiceId, InvoicePaid
    Application/
    Domain/
    Infrastructure/
  Dictionaries/           ← prosty moduł CRUD, bez podziału na warstwy domenowe
    Api/
    Currency.php
    DictionariesServiceProvider.php
    ...
app/                      ← tylko „skorupa” Laravela: bootstrap, rejestracja modułów
deptrac.yaml              ← automatyczne pilnowanie granic modułów
tests/Architecture/       ← to samo sprawdzenie jako test PHPUnit
```

## Jak moduły się komunikują

1. **Synchronicznie, przez publiczne API.** `Sales` przed przyjęciem zamówienia pyta
   `Dictionaries\Api\DictionariesFacade`, czy waluta jest obsługiwana.
2. **Asynchronicznie, przez zdarzenia integracyjne.** `Sales` publikuje `Sales\Api\Event\OrderPlaced`.
   `Billing` reaguje (`IssueInvoiceWhenOrderPlaced`) i wystawia fakturę. Gdy faktura zostanie
   opłacona, `Billing` publikuje `InvoicePaid`, a `Sales` oznacza zamówienie jako opłacone.

`Sales` nie wie nic o fakturach, a `Billing` nie zagląda do tabel `Sales`. Zdarzenia zawierają
**proste typy**, bo są kontraktem między modułami, a nie częścią modelu.

Na start zdarzenia idą przez wbudowany dispatcher Laravela (in-process). Listenery implementują
`ShouldQueue`, więc wystarczy skonfigurować kolejkę, żeby działały asynchronicznie.
Później można je przenieść na broker wiadomości, nie zmieniając kontraktów.

## Własne dane modułu

Każdy moduł ma własne migracje i prefiks tabel (`sales_`, `billing_`, `dictionaries_`).
**Żadnych joinów między modułami.** Jeśli `Billing` potrzebuje danych z zamówienia, dostaje je
w zdarzeniu albo pyta przez API.

## Każdy moduł może mieć inną architekturę

- `Dictionaries` to zwykły CRUD: model Eloquenta i kontroler (jak w `../01-layered-crud`).
- `Sales` i `Billing` mają podział na `Application`, `Domain` i `Infrastructure`.
  Gdyby domena sprzedaży urosła, `Sales` można przebudować na architekturę heksagonalną
  (zob. `../04-hexagonal-ddd`) bez dotykania innych modułów, o ile jego `Api/` się nie zmieni.

## Pilnowanie granic

```bash
composer require --dev deptrac/deptrac
vendor/bin/deptrac analyse          # w CI
php artisan test --filter=ModuleBoundariesTest
```

`deptrac.yaml` pozwala modułom korzystać z siebie nawzajem **tylko przez `Api/`**.
`tests/Architecture/ModuleBoundariesTest.php` robi to samo bez dodatkowych narzędzi:
przegląda importy w `src/` i zgłasza każdy import z wnętrza cudzego modułu.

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
