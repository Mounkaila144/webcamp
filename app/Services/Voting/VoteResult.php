<?php

namespace App\Services\Voting;

class VoteResult
{
    public function __construct(
        public string $status,
        public int $count,
        public ?string $message = null,
        public ?string $reason = null,
    ) {
    }
}
