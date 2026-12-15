# Wykresix

Wykresix to projekt studencki zespołu Tango realizowany w ramach przedmiotu Programowanie Aplikacji Webowych. Aplikacja umożliwi uczniom szkół ponadpodstawowych zapisywanie wyników testów diagnostycznych, przeglądanie historii oraz porównywanie własnych wyników ze statystykami zbiorczymi.

## Technologie

PHP, Symfony, Twig, Stimulus, Doctrine ORM i SQLite.

## Uruchomienie lokalne

### Wymagania

- PHP 8.2 lub nowsze z włączonymi rozszerzeniami Ctype, iconv, PCRE, Session, SimpleXML, Tokenizer i XML.
- Composer 2.

### Instalacja i start

Wykonaj poniższe polecenia w katalogu repozytorium.

```sh
composer install
php bin/console about
php -S 127.0.0.1:8000 -t public
```

Jeśli używasz przenośnego Composera, zastąp `composer install` poleceniem `php ścieżka/do/composer.phar install`.

Otwórz [http://127.0.0.1:8000](http://127.0.0.1:8000). Odpowiedź `Wykresix` oznacza, że Symfony obsługuje żądania HTTP. Zatrzymaj serwer skrótem `Ctrl+C`.

Dane dostępowe i inne sekrety zapisuj w lokalnym pliku `.env.local`.
