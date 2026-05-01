<?php

namespace App\Services\Voting;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TurnstileVerifier
{
    public function verify(Request $request): bool
    {
        if (! config('services.turnstile.enabled')) {
            return true;
        }

        $token = (string) $request->input('cf-turnstile-response', $request->input('captcha_token'));

        if ($token === '') {
            return false;
        }

        try {
            $response = Http::timeout(5)->asForm()->post(
                (string) config('services.turnstile.verify_url'),
                [
                    'secret'   => (string) config('services.turnstile.secret_key'),
                    'response' => $token,
                    'remoteip' => $request->ip(),
                ],
            );
        } catch (ConnectionException $e) {
            Log::warning('Turnstile connection failure — failing closed', ['error' => $e->getMessage()]);
            return false;
        }

        if (! $response->successful()) {
            return false;
        }

        return (bool) $response->json('success', false);
    }
}
