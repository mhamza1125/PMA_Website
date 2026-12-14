<?php

namespace App\Services;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;

/**
 * Applies the named limiters "orders-ip" and "orders-phone" (AppServiceProvider).
 * A place is taken before the order is saved and given back if saving fails, so
 * only real orders count and simultaneous requests cannot slip past the limit.
 */
class OrderLimiter
{
    /** @var list<array{string, int}> */
    private array $taken = [];

    public function take(string $ip, string $phone): bool
    {
        foreach (['orders-ip' => $ip, 'orders-phone' => $phone] as $name => $subject) {
            /** @var Limit $limit */
            $limit = RateLimiter::limiter($name)($subject);
            $key = "{$name}:{$limit->key}";

            $this->taken[] = [$key, $limit->decaySeconds];

            // RateLimiter can lose a count when the first two hits on a key overlap, hence the lock.
            $orders = Cache::lock("{$key}:lock", 10)->block(5, fn () => RateLimiter::increment($key, $limit->decaySeconds));

            if ($orders > $limit->maxAttempts) {
                $this->giveBack();

                return false;
            }
        }

        return true;
    }

    public function giveBack(): void
    {
        foreach ($this->taken as [$key, $decaySeconds]) {
            RateLimiter::decrement($key, $decaySeconds);
        }

        $this->taken = [];
    }
}
