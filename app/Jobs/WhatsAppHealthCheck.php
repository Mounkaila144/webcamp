<?php

namespace App\Jobs;

use App\Services\Notifications\Contracts\Notifier;
use App\Services\Notifications\NotificationMessage;
use App\Services\Settings\SettingsRepository;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class WhatsAppHealthCheck implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public const STATUS_KEY    = 'whatsapp.status';
    public const FAILURE_KEY   = 'whatsapp.consecutive_failures';
    public const FAILURE_LIMIT = 3;

    public function handle(Notifier $notifier, SettingsRepository $settings): void
    {
        $phone = (string) config('services.whatsapp.healthcheck_phone');

        if ($phone === '') {
            return;
        }

        $message = new NotificationMessage(
            recipient: $phone,
            body: 'WebCamp healthcheck — ' . now()->toIso8601String(),
            template: 'healthcheck',
        );

        $result = $notifier->send($message);

        if ($result->success) {
            $settings->set(self::FAILURE_KEY, 0);
            $settings->set(self::STATUS_KEY, 'up');
            return;
        }

        $failures = (int) $settings->get(self::FAILURE_KEY, 0) + 1;
        $settings->set(self::FAILURE_KEY, $failures);

        if ($failures >= self::FAILURE_LIMIT) {
            $settings->set(self::STATUS_KEY, 'down');
            Log::channel('whatsapp')->error('WhatsApp marked DOWN after consecutive failures', [
                'failures' => $failures,
                'error'    => $result->error,
            ]);
        }
    }
}
