<?php

namespace App\Services\Notifications\Contracts;

use App\Services\Notifications\NotificationMessage;
use App\Services\Notifications\NotifierResult;

interface Notifier
{
    public function send(NotificationMessage $message): NotifierResult;
}
