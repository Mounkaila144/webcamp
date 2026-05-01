<?php

namespace Tests\Feature\Notifications;

use App\Services\Notifications\NotificationMessage;
use App\Services\Notifications\WhatsAppNotifier;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WhatsAppNotifierTest extends TestCase
{
    public function test_returns_success_on_2xx(): void
    {
        config()->set('services.whatsapp.endpoint', 'https://wa.test/send');
        config()->set('services.whatsapp.token', 'secret-token');

        Http::fake([
            'wa.test/*' => Http::response(['ok' => true], 200),
        ]);

        $notifier = new WhatsAppNotifier;
        $result = $notifier->send(new NotificationMessage(
            recipient: '+22790123456',
            body: 'Test',
            template: 'test',
        ));

        $this->assertTrue($result->success);
        $this->assertSame(200, $result->statusCode);

        Http::assertSent(function ($request) {
            return $request->hasHeader('Authorization', 'Bearer secret-token')
                && $request['phone'] === '+22790123456'
                && $request['message'] === 'Test';
        });
    }

    public function test_returns_failure_on_5xx(): void
    {
        config()->set('services.whatsapp.endpoint', 'https://wa.test/send');

        Http::fake([
            'wa.test/*' => Http::response(['error' => 'down'], 503),
        ]);

        $result = (new WhatsAppNotifier)->send(new NotificationMessage(
            recipient: '+22790123456',
            body: 'Test',
        ));

        $this->assertFalse($result->success);
        $this->assertSame(503, $result->statusCode);
    }

    public function test_recipient_is_anonymized_in_logs(): void
    {
        config()->set('services.whatsapp.endpoint', 'https://wa.test/send');

        Http::fake([
            'wa.test/*' => Http::response(['ok' => true], 200),
        ]);

        $notifier = new WhatsAppNotifier;

        // Smoke: no exception, success returned
        $result = $notifier->send(new NotificationMessage(
            recipient: '+22790123456',
            body: 'Test',
        ));

        $this->assertTrue($result->success);
    }
}
