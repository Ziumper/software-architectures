[English](README.md) | **Polski**

# 02. Ten sam CRUD w układzie Vertical Slice

Ten sam słownik kategorii co w `../01-layered-crud`, ale w innym układzie.

## Czym jest Vertical Slice

Architekturę opisał Jimmy Bogard. Kod jest podzielony **według funkcji (przypadków użycia),
a nie według warstw**. Zamiast poziomych warstw (`Controllers/`, `Services/`, `Repositories/`)
są pionowe „plastry”: każdy zawiera wszystko, czego potrzebuje jedna operacja,
czyli endpoint, walidację, logikę i zapytanie do bazy.

Idea: **zmiany w systemie zwykle dotyczą jednej funkcji, a nie jednej warstwy**. Skoro tak,
kod jednej funkcji powinien leżeć razem. Plastry są od siebie niezależne, więc każdy może mieć
taką złożoność, jakiej potrzebuje.

## Kiedy stosować

CRUD i aplikacje z wieloma niezależnymi operacjami: panele, API, proste moduły. Dobrze sprawdza się
też jako wnętrze modułu modularnego monolitu. Gdy jedna operacja zaczyna mieć dużo reguł, można
wewnątrz plastra dodać model domenowy, nie zmieniając reszty.

## Struktura

```
app/Features/Categories/
  CreateCategory/     ← POST   /api/categories
    CreateCategoryEndpoint.php
    CreateCategoryRequest.php
  ListCategories/     ← GET    /api/categories
    ListCategoriesEndpoint.php
  RenameCategory/     ← PATCH  /api/categories/{category}
    RenameCategoryEndpoint.php
    RenameCategoryRequest.php
  DeleteCategory/     ← DELETE /api/categories/{category}
    DeleteCategoryEndpoint.php
  Category.php        ← wspólny model Eloquenta całej funkcji
  routes.php          ← trasy tej funkcji w jednym miejscu
```

Porównanie z architekturą warstwową:

| | Warstwowa (`01`) | Vertical Slice (`02`) |
|---|---|---|
| Podział | `Controllers/`, `Services/`, `Repositories/` | `CreateCategory/`, `ListCategories/`, … |
| Zmiana jednej funkcji | dotyka kilku katalogów | zwykle jednego katalogu |
| Współdzielenie | serwis wspólny dla wszystkich akcji | każdy plaster ma własny kod, wspólny jest tylko model |
| Dodanie nowej funkcji | dopisanie metod w kilku klasach | nowy katalog |

Na co zwrócić uwagę:

- **Każdy plaster może mieć inną złożoność.** `ListCategories` to jedno zapytanie, a gdyby
  `CreateCategory` urósł, mógłby dostać własny handler i obiekty domenowe, bez wpływu na resztę.
- **Endpointy są jednoakcyjne** (`__invoke`), więc nie ma rosnących „kontrolerów-worków”.
- **Duplikacja między plastrami jest akceptowana.** Lepiej powtórzyć dwie linijki niż sprzęgać
  niezależne funkcje wspólnym serwisem.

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
