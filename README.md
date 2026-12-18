# Redis TDD Counter

Учебный проект: счётчик посещений на Redis, разработанный по TDD.

## Стек

- PHP 8.3 (CLI)
- Redis 7
- Predis 3.x
- PHPUnit 11
- Docker Compose

## Архитектура

- `src/HitCounter.php` — обёртка над Redis-командами `INCR`, `INCRBY`, `GET`, `DEL`
- `src/InvalidKeyException.php` — исключение для невалидных ключей
- `tests/HitCounterTest.php` — тесты, покрывающие инкремент, чтение, сброс и валидацию

## Запуск тестов

```bash
docker compose run --rm php vendor/bin/phpunit
```

Redis поднимается автоматически сервисом redis из docker-compose.yml.
Перед каждым тестом выполняется FLUSHDB, чтобы тесты были изолированы.

## Пример использования
```php
$redis = new Predis\Client(['host' => 'redis']);
$counter = new App\HitCounter($redis);

$counter->increment('page:home');       // 1
$counter->increment('page:home');       // 2
$counter->increment('page:home', 5);    // 7
$counter->get('page:home');             // 7
$counter->reset('page:home');           // сброс
```