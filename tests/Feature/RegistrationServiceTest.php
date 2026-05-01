<?php

namespace Tests\Feature;

use App\Jobs\ResizeProfilePhoto;
use App\Jobs\SendWhatsAppNotification;
use App\Models\Candidate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RegistrationServiceTest extends TestCase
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

    public function test_creates_new_candidate_and_redirects_to_confirmation(): void
    {
        Bus::fake();

        $this->post('/inscription', $this->validPayload())
            ->assertRedirect();

        $this->assertDatabaseCount('candidates', 1);

        $candidate = Candidate::first();
        $this->assertSame('aicha-kane', $candidate->slug);
        $this->assertSame('aicha.kane@webcamp.test', $candidate->email);
        $this->assertSame('+22790123456', $candidate->phone);
        $this->assertSame(Candidate::STATUS_PENDING, $candidate->status);
    }

    public function test_idempotent_on_same_email(): void
    {
        Bus::fake();

        $this->post('/inscription', $this->validPayload());
        $this->post('/inscription', $this->validPayload(['phone' => '90999999']));

        $this->assertDatabaseCount('candidates', 1);
    }

    public function test_idempotent_on_same_phone(): void
    {
        Bus::fake();

        $this->post('/inscription', $this->validPayload());
        $this->post('/inscription', $this->validPayload(['email' => 'second@webcamp.test']));

        $this->assertDatabaseCount('candidates', 1);
    }

    public function test_phone_normalized_to_e164(): void
    {
        Bus::fake();

        $this->post('/inscription', $this->validPayload(['phone' => '00227 90 12 34 56']));

        $this->assertDatabaseHas('candidates', ['phone' => '+22790123456']);
    }

    public function test_slug_unique_with_collision(): void
    {
        Bus::fake();

        $this->post('/inscription', $this->validPayload());
        $this->post('/inscription', $this->validPayload([
            'email' => 'second@webcamp.test',
            'phone' => '90999999',
        ]));

        $slugs = Candidate::pluck('slug')->all();
        $this->assertCount(2, $slugs);
        $this->assertContains('aicha-kane', $slugs);
        $this->assertContains('aicha-kane-2', $slugs);
    }

    public function test_dispatches_resize_and_whatsapp_jobs(): void
    {
        Bus::fake();

        $this->post('/inscription', $this->validPayload());

        Bus::assertDispatched(ResizeProfilePhoto::class);
        Bus::assertDispatched(SendWhatsAppNotification::class);
    }

    public function test_redirect_to_existing_profile_on_idempotent_repost(): void
    {
        Bus::fake();

        $this->post('/inscription', $this->validPayload());
        $candidate = Candidate::first();

        $this->post('/inscription', $this->validPayload(['phone' => '90999999']))
            ->assertRedirect(route('candidate.profile', $candidate->slug))
            ->assertSessionHas('status');
    }
}
