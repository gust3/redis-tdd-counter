<?php

declare(strict_types=1);

namespace App\Tests;

use App\HitCounter;
use App\InvalidKeyException;
use PHPUnit\Framework\TestCase;
use Predis\Client;

final class HitCounterTest extends TestCase
{
    private Client $redis;
    private HitCounter $counter;

    protected function setUp(): void
    {
        $host = getenv('REDIS_HOST') ?: 'redis';
        $port = (int) (getenv('REDIS_PORT') ?: 6379);

        $this->redis = new Client([
            'scheme' => 'tcp',
            'host'   => $host,
            'port'   => $port,
        ]);

        $this->redis->flushdb();
        $this->counter = new HitCounter($this->redis);
    }

    public function testIncrementReturnsNewValue(): void
    {
        $result = $this->counter->increment('page:home');
        $this->assertSame(1, $result);
    }

    public function testIncrementTwiceReturnsTwo(): void
    {
        $this->counter->increment('page:home');
        $result = $this->counter->increment('page:home');
        $this->assertSame(2, $result);
    }

    public function testGetReturnsZeroForUnknownKey(): void
    {
        $this->assertSame(0, $this->counter->get('page:unknown'));
    }

    public function testResetSetsCounterToZero(): void
    {
        $this->counter->increment('page:home');
        $this->counter->reset('page:home');
        $this->assertSame(0, $this->counter->get('page:home'));
    }

    public function testEmptyKeyRaisesException(): void
    {
        $this->expectException(InvalidKeyException::class);
        $this->counter->increment('');
    }

    public function testKeyWithSpacesRaisesException(): void
    {
        $this->expectException(InvalidKeyException::class);
        $this->counter->increment('page home');
    }

    public function testIncrementByAmount(): void
    {
        $result = $this->counter->increment('page:home', 5);
        $this->assertSame(5, $result);
    }

    public function testIncrementByNegativeAmountRaisesException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->counter->increment('page:home', -1);
    }
}