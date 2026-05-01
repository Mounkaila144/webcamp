<?php

namespace App\Providers;

use App\Services\Notifications\Contracts\Notifier;
use App\Services\Notifications\LogOnlyNotifier;
use App\Services\Notifications\WhatsAppNotifier;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(Notifier::class, function () {
            $killSwitch = (bool) env('WHATSAPP_KILL_SWITCH', false);
            $enabled    = (bool) config('services.whatsapp.enabled');

            if ($killSwitch || ! $enabled) {
                return new LogOnlyNotifier;
            }

            return new WhatsAppNotifier;
        });
    }

    public function boot(): void
    {
        //
    }
}
