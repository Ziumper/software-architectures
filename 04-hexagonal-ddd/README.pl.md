[English](README.md) | **Polski**

# 04. Architektura heksagonalna (Ports & Adapters) + taktyczne DDD

Przypadek 3 z posta: **złożona domena biznesowa**. Moduł sprzedaży z zamówieniem, które ma
stany i reguły (zamówienie nie może być puste, opłacić można tylko nowe zamówienie,
kwota płatności musi się zgadzać z sumą, waluty nie wolno mieszać).

## Czym jest architektura heksagonalna

Wymyślił ją Alistair Cockburn. **Domena jest w środku, a cały świat zewnętrzny (HTTP, CLI,
baza danych, bramka płatności, kolejka) podłącza się do niej przez porty i adaptery.**

- **Port** to interfejs zdefiniowany przez rdzeń aplikacji: czego potrzebuje (`OrderRepository`,
  `PaymentGateway`) albo co oferuje (przypadki użycia).
- **Adapter** to implementacja portu dla konkretnej technologii: `EloquentOrderRepository`,
  `FakePaymentGateway`, kontroler HTTP, komenda Artisana.
- **Zależności wskazują do środka.** Domena nie importuje niczego z Laravela.

Clean Architecture (Robert C. Martin) i Onion Architecture (Jeffrey Palermo) różnią się nazwami
i liczbą pierścieni, ale reguła jest ta sama: **zależności tylko w stronę domeny**.

```
Adaptery wejściowe      Infrastructure/Http/PayForOrderController, Infrastructure/Console/PayForOrderCommand
        ↓
Warstwa aplikacji       Application/PayForOrderHandler, PlaceOrderHandler (orkiestracja, bez reguł)
        ↓
Domena                  Domain/Order, Money, OrderLine, OrderStatus, zdarzenia, wyjątki
        ↑
Porty                   Domain/OrderRepository, Application/Port/PaymentGateway, Application/Port/EventPublisher
        ↑
Adaptery wyjściowe      Infrastructure/Persistence/EloquentOrderRepository, Infrastructure/Payment/FakePaymentGateway,
                        Infrastructure/Events/LaravelEventPublisher
```

## Taktyczne DDD w tym projekcie

| Element | Gdzie | Co pokazuje |
|---|---|---|
| Agregat | `Domain/Order.php` | jedna granica spójności, pilnuje niezmienników, nie da się wejść w zły stan |
| Value Object | `Domain/Money.php`, `OrderId.php`, `OrderLine.php` | niemutowalne, porównywane po wartości, same się walidują |
| Zdarzenia domenowe | `Domain/Event/OrderPlaced.php`, `OrderPaid.php` | agregat je zbiera, handler publikuje po zapisie |
| Repozytorium | `Domain/OrderRepository.php` (port) + `Infrastructure/Persistence/EloquentOrderRepository.php` (adapter) | domena nie wie, gdzie są dane |
| Ubiquitous Language | `Order::pay()`, `Order::cancel()` | metody z języka biznesu, nie `setStatus(3)` |

## Model anemiczny kontra bogaty

W `examples/Anemic/` jest dla porównania ten sam przypadek w wersji anemicznej: encja z setterami
i reguły rozsiane po serwisach. Dwa serwisy mogą tam opłacić to samo zamówienie dwa razy.
W bogatym modelu (`Domain/Order.php`) drugie `pay()` rzuca `OrderCannotBePaidException`.

## Dlaczego Eloquent nie jest modelem domenowym

Eloquent to Active Record: model sam się zapisuje i ma publiczne atrybuty. To kłóci się z regułą,
że domena nie zależy od infrastruktury. Dlatego `Order` to zwykła klasa PHP, a
`EloquentOrderRepository` mapuje ją na `OrderRecord` (model Eloquenta) i z powrotem.
To koszt: więcej kodu mapującego. W zamian domenę testuje się bez bazy i bez frameworka.

## Testy

- `tests/Unit/Domain/` to czyste testy PHPUnit: bez Laravela i bez bazy. Działają nawet bez
  instalowania frameworka (`vendor/bin/phpunit tests/Unit`).
- `tests/Unit/Application/` testuje handler z adapterami w pamięci (`InMemoryOrderRepository`).
- `tests/Feature/` sprawdza adapter HTTP i Eloquenta razem z Laravelem.

## Kiedy warto, a kiedy to przerost formy

Warto, gdy reguł jest dużo, obiekty mają stany i przejścia, a wymagania często się zmieniają.
W prostym CRUD-zie (zob. `../01-layered-crud`) to więcej plików i mapowania bez realnej korzyści.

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
