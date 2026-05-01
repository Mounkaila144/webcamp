<?php

namespace App\Services\Registration;

use App\Models\Candidate;

class RegistrationResult
{
    public function __construct(
        public Candidate $candidate,
        public bool $isNew,
    ) {
    }
}
