<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RegistrationFormTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        Storage::fake('public');

        return array_merge([
            'first_name'           => 'Aïcha',
            'last_name'            => 'Kané',
            'email'                => 'aicha.kane@webcamp.test',
            'phone'                => '90123456',
            'university'           => 'Université Abdou Moumouni',
            'study_level'          => 'L3',
            'photo'                => UploadedFile::fake()->image('photo.jpg', 800, 800)->size(200),
            'consent_terms'        => '1',
            'consent_image_rights' => '1',
            'consent_age'          => '1',
        ], $overrides);
    }

    public function test_form_displays(): void
    {
        $this->get('/inscription')
            ->assertOk()
            ->assertSee('Mon inscription')
            ->assertSee('Université', false);
    }

    public function test_invalid_email_rejected(): void
    {
        $this->post('/inscription', $this->validPayload(['email' => 'not-an-email']))
            ->assertSessionHasErrors('email');
    }

    public function test_invalid_phone_rejected(): void
    {
        $this->post('/inscription', $this->validPayload(['phone' => '12345']))
            ->assertSessionHasErrors('phone');
    }

    public function test_missing_consent_rejected(): void
    {
        $this->post('/inscription', $this->validPayload(['consent_terms' => null]))
            ->assertSessionHasErrors('consent_terms');
    }

    public function test_too_large_photo_rejected(): void
    {
        Storage::fake('public');

        $this->post('/inscription', $this->validPayload([
            'photo' => UploadedFile::fake()->image('huge.jpg', 800, 800)->size(6000),
        ]))->assertSessionHasErrors('photo');
    }

    public function test_invalid_study_level_rejected(): void
    {
        $this->post('/inscription', $this->validPayload(['study_level' => 'M3']))
            ->assertSessionHasErrors('study_level');
    }
}
