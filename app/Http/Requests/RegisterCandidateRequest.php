<?php

namespace App\Http\Requests;

use App\Rules\PhoneNumberNigerRule;
use App\Support\PhoneNumberNiger;
use Illuminate\Foundation\Http\FormRequest;

class RegisterCandidateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name'           => ['required', 'string', 'min:2', 'max:60'],
            'last_name'            => ['required', 'string', 'min:2', 'max:60'],
            'email'                => ['required', 'email:rfc', 'max:120'],
            'phone'                => ['required', 'string', new PhoneNumberNigerRule],
            'university'           => ['required', 'string', 'max:120'],
            'study_level'          => ['required', 'in:L1,L2,L3,M1,M2,autre'],
            'photo'                => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'consent_terms'        => ['accepted'],
            'consent_image_rights' => ['accepted'],
            'consent_age'          => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required'           => 'Le prénom est requis.',
            'last_name.required'            => 'Le nom est requis.',
            'email.required'                => 'L\'email est requis.',
            'email.email'                   => 'L\'email doit être valide.',
            'phone.required'                => 'Le téléphone est requis.',
            'university.required'           => 'L\'université est requise.',
            'study_level.required'          => 'Le niveau d\'étude est requis.',
            'study_level.in'                => 'Niveau d\'étude invalide.',
            'photo.required'                => 'Une photo est requise.',
            'photo.image'                   => 'Le fichier doit être une image.',
            'photo.mimes'                   => 'Format autorisé : JPG, PNG ou WEBP.',
            'photo.max'                     => 'La photo doit faire moins de 5 Mo.',
            'consent_terms.accepted'        => 'Vous devez accepter les conditions de participation.',
            'consent_image_rights.accepted' => 'Vous devez accepter le droit à l\'image.',
            'consent_age.accepted'          => 'Vous devez confirmer avoir 18 ans ou plus.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $email = is_string($this->input('email')) ? mb_strtolower(trim($this->input('email'))) : null;

        $this->merge([
            'email'      => $email,
            'first_name' => is_string($this->input('first_name')) ? trim($this->input('first_name')) : $this->input('first_name'),
            'last_name'  => is_string($this->input('last_name')) ? trim($this->input('last_name')) : $this->input('last_name'),
        ]);
    }

    public function normalizedPhone(): string
    {
        return PhoneNumberNiger::normalize((string) $this->input('phone'));
    }
}
