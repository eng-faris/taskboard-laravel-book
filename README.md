# TaskBoard: companion code for "Laravel from Zero to Professional"

This repository holds the capstone application (a Project and Task Tracker) built step by step in the book
*Laravel from Zero to Professional* by Eng. Faris Aljohani.

It contains the **final state** of the project at the end of Chapter 21: registration and login, roles and policies,
a REST API with Sanctum tokens, queued mail notifications, and an automated test suite of 40 tests.

## Versions used

| Component | Version |
| --- | --- |
| Laravel | 13.44.1 |
| PHP | 8.6.0 RC5 (the project requires PHP 8.3 or later) |
| Composer | 2.11.1 |
| Database | SQLite |

## Run it

```bash
git clone https://github.com/eng-faris/taskboard-laravel-book.git
cd taskboard-laravel-book
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

## Run the tests

```bash
php artisan test
```

At the end of Chapter 21 the suite reports 40 tests and 92 assertions.

## Notes

- There is no `composer.lock` in this repository on purpose. Without it, `composer install` picks package versions that fit
  *your* PHP version (8.3 or later), instead of the versions that suited the author's PHP release candidate.
- The code of each chapter is shown in the book with its file path. This repository is the finished project, not a
  per-chapter history.
- Some short demonstration files from the book (for example the PHP experiments of Chapter 2 and the temporary probe tests of
  Chapter 17) are not part of the final project and are not included.
- The application was run locally. It was not deployed to a public server.

## License

The code in this repository is released under the [MIT License](LICENSE).
