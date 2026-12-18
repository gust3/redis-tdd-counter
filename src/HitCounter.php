<?php

declare(strict_types=1);

namespace App;

use Predis\Client;

final class HitCounter
{
    public function __construct(private Client $redis)
    {
    }

    public function increment(string $key, int $amount = 1): int
    {
        $this->validateKey($key);

        if ($amount < 1) {
            throw new \InvalidArgumentException('amount must be positive');
        }

        return (int) $this->redis->incrby($key, $amount);
    }

    public function get(string $key): int
    {
        $this->validateKey($key);

        $value = $this->redis->get($key);

        return $value !== null ? (int) $value : 0;
    }

    public function reset(string $key): void
    {
        $this->validateKey($key);

        $this->redis->del($key);
    }

    private function validateKey(string $key): void
    {
        if (!preg_match('/^[a-zA-Z0-9:_-]+$/', $key)) {
            throw new InvalidKeyException("Invalid key: {$key}");
        }
    }
}