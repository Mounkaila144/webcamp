<?php

namespace App\Services\Voting;

class VoteDecision
{
    public const STATUS_VALID            = 'valid';
    public const STATUS_DUPLICATE        = 'duplicate';
    public const STATUS_REJECTED         = 'rejected';
    public const STATUS_REQUIRES_CAPTCHA = 'requires_captcha';

    private function __construct(
        public string $status,
        public ?string $reason = null,
        public ?string $message = null,
    ) {
    }

    public static function valid(): self
    {
        return new self(self::STATUS_VALID);
    }

    public static function duplicate(string $message): self
    {
        return new self(self::STATUS_DUPLICATE, message: $message);
    }

    public static function rejected(string $reason, ?string $message = null): self
    {
        return new self(self::STATUS_REJECTED, reason: $reason, message: $message);
    }

    public static function requiresCaptcha(string $reason = 'rate_limit'): self
    {
        return new self(self::STATUS_REQUIRES_CAPTCHA, reason: $reason);
    }

    public function isValid(): bool
    {
        return $this->status === self::STATUS_VALID;
    }
}
