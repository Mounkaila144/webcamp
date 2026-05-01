<?php

namespace App\Jobs;

use App\Services\Notifications\Contracts\Notifier;
use App\Services\Notifications\NotificationMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendWhatsAppNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 5;

    /**
     * @return array<int, int>
     */
    public function backoff(): array
    {
        return [10, 30, 120, 600];
    }

    public function __construct(public NotificationMessage $message)
    {
    }

    public function handle(Notifier $notifier): void
    {
        $result = $notifier->send($this->message);

        if (! $result->success) {
            $this->release($this->backoff()[$this->attempts() - 1] ?? 600);
        }
    }
}
