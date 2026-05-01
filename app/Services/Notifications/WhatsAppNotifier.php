<?php

namespace App\Services\Notifications;

use App\Services\Notifications\Contracts\Notifier;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppNotifier implements Notifier
{
    public function send(NotificationMessage $message): NotifierResult
    {
        $masked = $this->maskRecipient($message->recipient);

        try {
            $response = Http::asJson()
                ->withToken((string) config('services.whatsapp.token'))
                ->timeout(8)
                ->post((string) config('services.whatsapp.endpoint'), [
                    'phone'   => $message->recipient,
                    'message' => $message->body,
                ]);
        } catch (ConnectionException $e) {
            Log::channel('whatsapp')->warning('WhatsApp connection failure', [
                'recipient' => $masked,
                'template'  => $message->template,
                'error'     => $e->getMessage(),
            ]);
            return NotifierResult::failure(0, $e->getMessage());
        }

        if (! $response->successful()) {
            Log::channel('whatsapp')->warning('WhatsApp non-2xx response', [
                'recipient' => $masked,
                'template'  => $message->template,
                'status'    => $response->status(),
                'body'      => $response->body(),
            ]);
            return NotifierResult::failure($response->status(), 'whatsapp_http_error');
        }

        Log::channel('whatsapp')->info('WhatsApp message sent', [
            'recipient' => $masked,
            'template'  => $message->template,
            'status'    => $response->status(),
        ]);

        return NotifierResult::success($response->status());
    }

    private function maskRecipient(string $recipient): string
    {
        $digits = preg_replace('/\D+/', '', $recipient) ?? '';
        if (strlen($digits) <= 4) {
            return '***';
        }
        $start = substr($digits, 0, 4);
        $end   = substr($digits, -2);
        return '+' . $start . str_repeat('*', max(0, strlen($digits) - 6)) . $end;
    }
}
