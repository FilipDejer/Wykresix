# Wykresix

Wykresix to projekt studencki zespołu Tango realizowany w ramach przedmiotu Programowanie Aplikacji Webowych. Aplikacja umożliwi uczniom szkół ponadpodstawowych zapisywanie wyników testów diagnostycznych, przeglądanie historii oraz porównywanie własnych wyników ze statystykami zbiorczymi.

## Technologie

PHP, Symfony, Twig, Stimulus, AssetMapper, Doctrine ORM i SQLite.

## Uruchomienie lokalne

### Wymagania

- PHP 8.2 lub nowsze z włączonymi rozszerzeniami Ctype, iconv, PCRE, Session, SimpleXML, Tokenizer, PDO_SQLite i XML.
- Composer 2.

### Instalacja i start

Wykonaj poniższe polecenia w katalogu repozytorium.

```sh
composer install
php bin/console doctrine:migrations:migrate -n
php bin/console app:seed
php -S 127.0.0.1:8000 -t public public/index.php
```

Jeśli używasz przenośnego Composera, zastąp `composer install` poleceniem `php ścieżka/do/composer.phar install`.

Otwórz [http://127.0.0.1:8000](http://127.0.0.1:8000). Strona startowa powinna wyświetlić nagłówek „Wykresix”, a przycisk „O projekcie” powinien rozwijać i zwijać opis. Composer pobiera również moduły JavaScript dla AssetMappera. Zatrzymaj serwer skrótem `Ctrl+C`.

Dane dostępowe i inne sekrety zapisuj w lokalnym pliku `.env.local`.

## Baza SQLite

W środowisku dev baza znajduje się w `var/data_dev.sqlite`. Polecenie `app:seed` wypełnia pustą bazę 25 wynikami pięciu fikcyjnych uczniów. Pomija import, jeśli istnieją już uczniowie, kategorie lub testy. Hasła są losowe i przechowywane wyłącznie jako skróty.

Kategoria oznacza przedmiot. Przedmiot i data identyfikują wspólny test diagnostyczny. Uczeń może mieć jeden wynik z danego testu (0–100%) z opcjonalnym opisem. W danych przykładowych matematyka i język polski występują w dwóch terminach, co pozwala porównać wyniki w czasie.
