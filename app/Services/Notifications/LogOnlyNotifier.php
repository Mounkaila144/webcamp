<?php

namespace App\Services\Notifications;

use App\Services\Notifications\Contracts\Notifier;
use Illuminate\Support\Facades\Log;

class LogOnlyNotifier implements Notifier
{
    public function send(NotificationMessage $message): NotifierResult
    {
        Log::channel('whatsapp')->info('WhatsApp message (log-only)', [
            'recipient' => $message->recipient,
            'template'  => $message->template,
            'body'      => $message->body,
        ]);

        return NotifierResult::success(200);
    }
}
