<?php
// app/src/Cache/RedisCache.php

namespace App\Cache;

use Predis\Client;
use Throwable;

class RedisCache
{
    private ?Client $client = null;
    private bool $available = false;

    public function __construct()
    {
        $host = getenv('REDIS_HOST') ?: 'redis';
        $port = (int) (getenv('REDIS_PORT') ?: 6379);

        try {
            $this->client = new Client([
                'scheme'  => 'tcp',
                'host'    => $host,
                'port'    => $port,
                'timeout' => 1.5,
            ]);
            $this->client->ping();
            $this->available = true;
        } catch (Throwable $e) {
            // Fall back silently to MySQL if Redis is unreachable
            $this->available = false;
        }
    }

    /**
     * Fetch a JSON-decoded value from Redis, or return null on miss/failure.
     */
    public function get(string $key): mixed
    {
        if (!$this->available || !$this->client) {
            return null;
        }

        try {
            $cached = $this->client->get($key);
            return $cached !== null ? json_decode($cached, true) : null;
        } catch (Throwable $e) {
            return null;
        }
    }

    /**
     * Store a value in Redis as JSON with a Time-To-Live (TTL) in seconds.
     */
    public function set(string $key, mixed $value, int $ttlSeconds = 300): bool
    {
        if (!$this->available || !$this->client) {
            return false;
        }

        try {
            $this->client->setex($key, $ttlSeconds, json_encode($value));
            return true;
        } catch (Throwable $e) {
            return false;
        }
    }

    /**
     * Delete one or more cache keys (call this when clothes are added, edited, or sold).
     */
    public function delete(string ...$keys): void
    {
        if (!$this->available || !$this->client || empty($keys)) {
            return;
        }

        try {
            $this->client->del($keys);
        } catch (Throwable $e) {
            // Ignore cache invalidation errors
        }
    }
}