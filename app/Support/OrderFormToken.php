<?php

namespace App\Support;

use App\Services\Pricing;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

/**
 * A one-time token placed in the order form. It is encrypted, so the browser
 * cannot change it, and it answers three questions when the form comes back:
 * was this form already used, how long was it open, and which prices did it show?
 */
final readonly class OrderFormToken
{
    private function __construct(
        public string $id,
        public int $shownAt,
        public int $unitPrice,
        public int $deliveryCharge,
    ) {}

    public static function issue(Pricing $pricing): self
    {
        return new self((string) Str::uuid(), now()->getTimestamp(), $pricing->unitPrice, $pricing->deliveryCharge);
    }

    /**
     * After a validation error the buyer keeps the same token, so a quick
     * correction is not mistaken for a robot. Only the prices are refreshed.
     */
    public static function reuseOrIssue(mixed $previous, Pricing $pricing): self
    {
        $token = self::read($previous);

        return $token
            ? new self($token->id, $token->shownAt, $pricing->unitPrice, $pricing->deliveryCharge)
            : self::issue($pricing);
    }

    public static function read(mixed $value): ?self
    {
        if (! is_string($value)) {
            return null;
        }

        try {
            $content = Crypt::decryptString($value);
        } catch (DecryptException) {
            return null;
        }

        // Cookies are encrypted with the same key, so check that this really is one of our tokens.
        if (! preg_match('/^([0-9a-f-]{36})\|(\d+)\|(\d+)\|(\d+)$/D', $content, $parts)) {
            return null;
        }

        return new self($parts[1], (int) $parts[2], (int) $parts[3], (int) $parts[4]);
    }

    public function secondsOpen(): int
    {
        return now()->getTimestamp() - $this->shownAt;
    }

    public function showed(Pricing $pricing): bool
    {
        return $this->unitPrice === $pricing->unitPrice && $this->deliveryCharge === $pricing->deliveryCharge;
    }

    public function __toString(): string
    {
        return Crypt::encryptString(implode('|', [$this->id, $this->shownAt, $this->unitPrice, $this->deliveryCharge]));
    }
}
