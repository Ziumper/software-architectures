[English](README.md) | **Polski**

# 07. Saga / Process Manager

Z posta: Saga albo Process Manager przydają się **dla procesów rozciągniętych w czasie lub
obejmujących kilka agregatów albo modułów**, np. zamówienie, płatność, rezerwacja towaru i wysyłka.

## Czym jest saga

Jedna transakcja bazodanowa nie obejmie kilku modułów (a tym bardziej kilku serwisów).
Saga dzieli proces na **kroki z lokalnymi transakcjami**. Każdy krok ma
**akcję kompensującą**, która cofa jego skutki, jeśli dalszy krok się nie powiedzie.

Są dwa style:

- **Choreografia:** moduły same reagują na swoje zdarzenia, nie ma centralnego koordynatora.
  Tak działa przepływ `OrderPlaced → faktura` w `../03-modular-monolith`. Prosto przy 2–3 krokach,
  ale przy dłuższych procesach trudno zobaczyć, gdzie proces jest i kto co robi.
- **Orkiestracja (Process Manager):** jeden obiekt zna cały proces, pamięta jego stan, reaguje
  na zdarzenia i wysyła kolejne komendy. **Ten projekt pokazuje właśnie ten styl.**

## Proces w tym projekcie

```
OrderPlaced ──► ReserveStock ──► StockReserved ──► CapturePayment ──► PaymentCaptured ──► ShipOrder ──► OrderShipped ✔
                     │                                   │
                     ▼                                   ▼
               StockUnavailable                    PaymentFailed
                     │                                   │
                     ▼                                   ▼
               CancelOrder ✘                     ReleaseStock (kompensacja) → CancelOrder ✘

Brak odpowiedzi przez 30 min na którymkolwiek kroku → timeout → kompensacja wykonanych kroków.
```

| Plik | Co pokazuje |
|---|---|
| `src/Fulfillment/OrderFulfillmentProcess.php` | **Process Manager**: maszyna stanów, decyduje o następnym kroku i kompensacji |
| `src/Fulfillment/ProcessState.php` | stany procesu (enum) |
| `src/Fulfillment/OrderFulfillmentHandler.php` | podłącza zdarzenia z modułów do procesu, zapisuje stan, wysyła komendy |
| `src/Fulfillment/ProcessRepository.php` | trwały stan procesu w tabeli `order_fulfillment_processes` |
| `src/Fulfillment/Console/ExpireStaleProcessesCommand.php` | obsługa timeoutów (uruchamiana z harmonogramu) |
| `src/Shared/ContainerCommandBus.php` | prosta szyna komend: komenda → moduł, który ją wykonuje |
| `src/Inventory`, `src/Payments`, `src/Shipping`, `src/Sales` | uproszczone moduły: przyjmują komendy i publikują zdarzenia |

## Na co zwrócić uwagę

- **Stan procesu jest trwały.** Proces trwa minuty albo dni, a serwer może się w tym czasie
  zrestartować. Dlatego stan jest w bazie, a nie w pamięci.
- **Idempotentność.** Zdarzenia z kolejki mogą przyjść dwa razy albo w złej kolejności.
  Process Manager ignoruje zdarzenia, które nie pasują do bieżącego stanu (`isExpected()`).
- **Kompensacja to nie rollback.** Pieniędzy pobranych z karty nie da się „odpisać” z bazy,
  trzeba wykonać zwrot. Rezerwację towaru trzeba aktywnie zwolnić.
- **Logika procesu nie dotyka Laravela.** `OrderFulfillmentProcess` zwraca listę komend do wysłania,
  więc testuje się go jednostkowo (`tests/Unit/OrderFulfillmentProcessTest.php`).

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
