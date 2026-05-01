<?php

namespace App\Services\Notifications;

class NotifierResult
{
    public function __construct(
        public bool $success,
        public int $statusCode = 0,
        public ?string $error = null,
    ) {
    }

    public static function success(int $statusCode = 200): self
    {
        return new self(true, $statusCode);
    }

    public static function failure(int $statusCode, string $error): self
    {
        return new self(false, $statusCode, $error);
    }
}
