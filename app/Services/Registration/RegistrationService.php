<?php

namespace App\Services\Registration;

use App\Http\Requests\RegisterCandidateRequest;
use App\Jobs\ResizeProfilePhoto;
use App\Jobs\SendWhatsAppNotification;
use App\Models\Candidate;
use App\Notifications\CandidateRegistered;
use App\Services\Templates\WhatsAppTemplateRenderer;
use App\Support\Slug;
use Illuminate\Support\Facades\DB;

class RegistrationService
{
    public function __construct(private readonly WhatsAppTemplateRenderer $renderer)
    {
    }

    public function register(RegisterCandidateRequest $request): RegistrationResult
    {
        $email = (string) $request->input('email');
        $phone = $request->normalizedPhone();

        $existing = Candidate::query()
            ->where('email', $email)
            ->orWhere('phone', $phone)
            ->first();

        if ($existing !== null) {
            return new RegistrationResult($existing, isNew: false);
        }

        $photoPath = $request->file('photo')->store('profiles', 'public');

        $candidate = DB::transaction(function () use ($request, $email, $phone, $photoPath) {
            $slug = Slug::generateUniqueForCandidate(
                (string) $request->input('first_name'),
                (string) $request->input('last_name'),
            );

            return Candidate::create([
                'slug'                 => $slug,
                'first_name'           => (string) $request->input('first_name'),
                'last_name'            => (string) $request->input('last_name'),
                'email'                => $email,
                'phone'                => $phone,
                'university'           => (string) $request->input('university'),
                'study_level'          => (string) $request->input('study_level'),
                'photo_path'           => $photoPath,
                'status'               => Candidate::STATUS_PENDING,
                'consent_terms'        => true,
                'consent_image_rights' => true,
            ]);
        });

        ResizeProfilePhoto::dispatch($candidate)->afterCommit();

        $message = (new CandidateRegistered($candidate))->toMessage($this->renderer);
        SendWhatsAppNotification::dispatch($message)->afterCommit();

        return new RegistrationResult($candidate, isNew: true);
    }
}
