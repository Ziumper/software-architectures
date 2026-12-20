[English](README.md) | **Polski**

# 01. CRUD w architekturze warstwowej (Layered, N-tier)

Przypadek 1 z posta: prosty słownik kategorii produktów. Reguł biznesowych prawie nie ma,
kończą się na walidacji.

## Czym jest architektura warstwowa

Najstarsza i najbardziej znana architektura. Kod dzieli się **według odpowiedzialności technicznej**
na warstwy ułożone jedna na drugiej: prezentacja, logika biznesowa, dostęp do danych.
Każda warstwa korzysta tylko z warstwy pod sobą. Dzięki temu wiadomo, gdzie czego szukać,
a framework (tu Laravel) od razu podpowiada taki podział.

Wady wychodzą przy większej złożoności: jedna zmiana funkcji dotyka wszystkich warstw,
serwisy rosną w „worki” na logikę, a logika biznesowa zależy od bazy danych (warstwa niżej).

## Kiedy stosować

Proste zarządzanie danymi: słowniki, panel administracyjny, katalog produktów, ustawienia.
Aplikacja głównie zapisuje i odczytuje dane, a logika kończy się na walidacji.

## Struktura


```
Controller  →  Service  →  Repository (Eloquent)  →  baza danych
```

| Warstwa | Plik | Odpowiedzialność |
|---|---|---|
| Prezentacja | `app/Http/Controllers/CategoryController.php` | HTTP: wejście, kod odpowiedzi, JSON |
| Walidacja wejścia | `app/Http/Requests/StoreCategoryRequest.php` | reguły walidacji (framework robi resztę) |
| Logika | `app/Services/CategoryService.php` | prosta logika, np. wygenerowanie sluga |
| Dostęp do danych | `app/Repositories/CategoryRepository.php` | zapytania Eloquenta w jednym miejscu |
| Model | `app/Models/Category.php` | encja ORM, jednocześnie model danych |

Na co zwrócić uwagę:

- **Encja ORM jest modelem.** Nie ma osobnego modelu domenowego ani mapowania między warstwami.
- **Framework robi większość pracy:** routing, walidacja (`FormRequest`), serializacja (`JsonResource`), ORM.
- **Zależności idą w jedną stronę:** kontroler zna serwis, serwis zna repozytorium. Nigdy odwrotnie.
- W tak prostym kodzie repozytorium jest opcjonalne. Można wołać Eloquenta bezpośrednio z serwisu.
  Zostawiłem je, żeby warstwy były wyraźnie widoczne.

Sygnał ostrzegawczy z posta: jeśli w `CategoryService` zaczną się mnożyć `if`-y z regułami
biznesowymi (stany, wyjątki od reguł), to czas przenieść ten obszar do bogatszego modelu
(zob. `../04-hexagonal-ddd`).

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
