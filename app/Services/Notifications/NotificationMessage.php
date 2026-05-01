<?php

namespace App\Services\Notifications;

class NotificationMessage
{
    public function __construct(
        public string $recipient,
        public string $body,
        public ?string $template = null,
        public array $context = [],
    ) {
    }
}
