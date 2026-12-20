[English](README.md) | **Polski**

# 06. Event Sourcing

Z posta: Event Sourcing warto rozważyć, **gdy potrzebujesz pełnej historii zmian**: audytu,
odtwarzania stanu z przeszłości albo analizy, jak doszło do danego wyniku. To duży koszt
złożoności, więc nie stosuję go domyślnie.

## Czym jest Event Sourcing

W klasycznym podejściu w bazie trzymamy **aktualny stan** (`status = 'paid'`), a historia ginie
przy każdym `UPDATE`. W Event Sourcingu **źródłem prawdy jest sekwencja zdarzeń**:

```
stream: order-7f3a…
  v1  OrderPlaced        { customerId: c-1, lines: [...] }
  v2  OrderLineAdded     { sku: PEN-1, quantity: 1, unitPriceInCents: 500 }
  v3  DiscountApplied    { code: WELCOME10, percent: 10 }
  v4  OrderPaid          { amountInCents: 9 448 }
```

Stan agregatu to wynik „odtworzenia” zdarzeń po kolei (`apply…()`). Zdarzeń się nie zmienia
ani nie usuwa, tylko dopisuje nowe.

```
komenda → agregat (odtworzony ze zdarzeń) → nowe zdarzenia → Event Store (append-only)
                                                                    │
                                                                    ▼
                                                     projektory → read modele (SQL)
```

## Co jest w projekcie

| Plik | Co pokazuje |
|---|---|
| `src/Orders/Domain/Order.php` | agregat: metody biznesowe tylko **nagrywają** zdarzenia, a stan zmieniają metody `apply…()` |
| `src/EventSourcing/AggregateRoot.php` | wspólna mechanika: `recordThat()`, `reconstituteFrom()`, numer wersji |
| `src/EventSourcing/EventStore.php` | port magazynu zdarzeń |
| `src/EventSourcing/DatabaseEventStore.php` | adapter na tabeli `event_store` z **optymistyczną współbieżnością** (unikalne `stream_id + version`) |
| `src/EventSourcing/InMemoryEventStore.php` | adapter do testów |
| `src/Orders/Projection/OrderHistoryProjector.php` | read model z historią zmian do audytu |
| `src/Orders/Projection/OrderTotalsProjector.php` | read model z bieżącymi sumami do list |
| `src/Orders/Console/ReplayProjectionsCommand.php` | odbudowa read modeli przez ponowne odtworzenie wszystkich zdarzeń |
| `src/Orders/Application/OrderStateAt.php` | „podróż w czasie”: stan zamówienia w dowolnym momencie |

## Na co zwrócić uwagę

- **Zdarzenia to kontrakt na zawsze.** Raz zapisanego zdarzenia nie zmienisz. Zmiana schematu
  wymaga wersjonowania i upcastingu (`EventSerializer` ma miejsce na mapowanie starych wersji).
- **Read modele są wtórne.** Można je wyrzucić i odbudować (`php artisan orders:replay`),
  także w nowym kształcie, z pełnej historii.
- **Współbieżność.** Dwa równoległe zapisy do tego samego strumienia kończą się
  `ConcurrencyException` zamiast cichego nadpisania.
- **Snapshoty** przydają się dopiero przy długich strumieniach (setki zdarzeń). Tu ich nie ma.
- W prawdziwym projekcie warto rozważyć gotową bibliotekę, np. EventSauce lub
  `spatie/laravel-event-sourcing`. Tu mechanika jest napisana ręcznie, żeby było ją widać.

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
