[English](README.md) | **Polski**

# Architektury oprogramowania: przykładowe projekty w PHP + Laravel

Projekty do posta
[„Architektura oprogramowania: CRUD, moduł modularnego monolitu i złożona domena”](https://ziumper.github.io/pl/blog/2026/software-architecture-crud-module-complex-domain/).
Każdy katalog pokazuje jeden koncept z posta na tym samym przykładzie sklepu (kategorie,
zamówienia, faktury), więc łatwo porównać podejścia.

> To są **szkielety do czytania**, nie gotowe aplikacje. Zawierają tylko pliki, które pokazują
> architekturę. Instrukcja uruchomienia na bazie świeżego Laravela jest w README każdego projektu.

| Projekt | Koncept | Przypadek z posta | Co zobaczysz |
|---|---|---|---|
| [`01-layered-crud`](01-layered-crud/) | Architektura warstwowa | 1: CRUD | Controller → Service → Repository → Eloquent |
| [`02-crud-vertical-slice`](02-crud-vertical-slice/) | Vertical Slice | 1: CRUD | ten sam CRUD podzielony według przypadków użycia |
| [`03-modular-monolith`](03-modular-monolith/) | Modularny monolit, bounded context, zdarzenia integracyjne | 2: moduł | moduły Sales, Billing, Dictionaries z publicznym API, Deptrac i test granic |
| [`04-hexagonal-ddd`](04-hexagonal-ddd/) | Heksagonalna (Ports & Adapters) + taktyczne DDD | 3: złożona domena | agregat `Order`, `Money`, porty i adaptery, model anemiczny dla porównania |
| [`05-cqrs`](05-cqrs/) | CQRS | „Kiedy dołożyć więcej” | osobny model zapisu (agregat) i odczytu (projekcja SQL) |
| [`06-event-sourcing`](06-event-sourcing/) | Event Sourcing | „Kiedy dołożyć więcej” | event store, odtwarzanie stanu, projekcje, podróż w czasie |
| [`07-saga-process-manager`](07-saga-process-manager/) | Saga / Process Manager | „Kiedy dołożyć więcej” | proces zamówienie → magazyn → płatność → wysyłka z kompensacją |

## Jak czytać

1. Zacznij od `01` i `02`: ten sam problem, dwa układy kodu.
2. `03` pokazuje, że w jednym systemie moduły mogą mieć różną architekturę
   (Dictionaries to CRUD, Sales i Billing mają warstwy).
3. `04` to model z prawdziwymi regułami. Porównaj `src/Sales/Domain/Order.php`
   z `examples/Anemic/`.
4. `05`–`07` to dodatki, które dokłada się dopiero z konkretnego powodu.

Myśl przewodnia z posta: **architekturę dobieram do złożoności i tempa zmian w danym obszarze**,
a nie stosuję jednej wszędzie.

## Wymagania

PHP 8.3+, Composer i Laravel 12. Testy domenowe w `04`, `06` i `07` nie potrzebują frameworka
ani bazy danych.
