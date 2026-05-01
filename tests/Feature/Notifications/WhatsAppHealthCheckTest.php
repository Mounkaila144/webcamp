<?php

namespace Tests\Feature\Notifications;

use App\Jobs\WhatsAppHealthCheck;
use App\Services\Notifications\Contracts\Notifier;
use App\Services\Notifications\NotificationMessage;
use App\Services\Notifications\NotifierResult;
use App\Services\Settings\SettingsRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WhatsAppHealthCheckTest extends TestCase
{
    use RefreshDatabase;

    private function bindFakeNotifier(bool $shouldFail): void
    {
        $this->app->bind(Notifier::class, fn () => new class($shouldFail) implements Notifier {
            public function __construct(private bool $shouldFail) {}
            public function send(NotificationMessage $message): NotifierResult
            {
                return $this->shouldFail
                    ? NotifierResult::failure(500, 'fake fail')
                    : NotifierResult::success(200);
            }
        });
    }

    public function test_marks_status_up_on_success(): void
    {
        config()->set('services.whatsapp.healthcheck_phone', '+22790000000');
        $this->bindFakeNotifier(shouldFail: false);

        WhatsAppHealthCheck::dispatchSync();

        $settings = app(SettingsRepository::class);
        $this->assertSame('up', $settings->get(WhatsAppHealthCheck::STATUS_KEY));
        $this->assertSame(0, $settings->get(WhatsAppHealthCheck::FAILURE_KEY));
    }

    public function test_marks_status_down_after_three_consecutive_failures(): void
    {
        config()->set('services.whatsapp.healthcheck_phone', '+22790000000');
        $this->bindFakeNotifier(shouldFail: true);

        for ($i = 0; $i < 3; $i++) {
            WhatsAppHealthCheck::dispatchSync();
        }

        $settings = app(SettingsRepository::class);
        $this->assertSame('down', $settings->get(WhatsAppHealthCheck::STATUS_KEY));
        $this->assertGreaterThanOrEqual(3, $settings->get(WhatsAppHealthCheck::FAILURE_KEY));
    }

    public function test_two_failures_alone_dont_mark_down(): void
    {
        config()->set('services.whatsapp.healthcheck_phone', '+22790000000');
        $this->bindFakeNotifier(shouldFail: true);

        WhatsAppHealthCheck::dispatchSync();
        WhatsAppHealthCheck::dispatchSync();

        $settings = app(SettingsRepository::class);
        $this->assertNotSame('down', $settings->get(WhatsAppHealthCheck::STATUS_KEY));
    }
}
