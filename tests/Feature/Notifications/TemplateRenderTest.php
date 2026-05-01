<?php

namespace Tests\Feature\Notifications;

use App\Models\Candidate;
use App\Notifications\CandidateRegistered;
use App\Notifications\CandidateRejected;
use App\Notifications\CandidateValidated;
use App\Notifications\ContestReminderD1;
use App\Notifications\PhotoRequestedAgain;
use App\Services\Templates\WhatsAppTemplateRenderer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TemplateRenderTest extends TestCase
{
    use RefreshDatabase;

    private function renderer(): WhatsAppTemplateRenderer
    {
        return app(WhatsAppTemplateRenderer::class);
    }

    public function test_registered_template_substitutes_variables(): void
    {
        $candidate = Candidate::factory()->create([
            'first_name' => 'Aïcha',
            'slug'       => 'aicha-kane',
        ]);

        $message = (new CandidateRegistered($candidate))->toMessage($this->renderer());

        $this->assertStringContainsString('Aïcha', $message->body);
        $this->assertStringContainsString($candidate->profile_url, $message->body);
        $this->assertSame($candidate->phone, $message->recipient);
    }

    public function test_validated_template_includes_profile(): void
    {
        $candidate = Candidate::factory()->validated()->create(['first_name' => 'Boubakar']);

        $message = (new CandidateValidated($candidate))->toMessage($this->renderer());

        $this->assertStringContainsString('Boubakar', $message->body);
        $this->assertStringContainsString('validée', $message->body);
    }

    public function test_rejected_template_includes_reason(): void
    {
        $candidate = Candidate::factory()->rejected('photo non conforme')->create(['first_name' => 'Fatima']);

        $message = (new CandidateRejected($candidate))->toMessage($this->renderer());

        $this->assertStringContainsString('Fatima', $message->body);
        $this->assertStringContainsString('photo non conforme', $message->body);
    }

    public function test_photo_requested_template_includes_inscription_url(): void
    {
        $candidate = Candidate::factory()->create(['first_name' => 'Idriss']);

        $message = (new PhotoRequestedAgain($candidate))->toMessage($this->renderer());

        $this->assertStringContainsString('Idriss', $message->body);
        $this->assertStringContainsString(url('/inscription'), $message->body);
    }

    public function test_reminder_template_mentions_lieu(): void
    {
        $candidate = Candidate::factory()->create();

        $message = (new ContestReminderD1($candidate))->toMessage($this->renderer());

        $this->assertStringContainsString('Niamey', $message->body);
    }

    public function test_all_templates_under_1024_chars(): void
    {
        $candidate = Candidate::factory()->rejected('lorem ipsum dolor')->create();

        foreach ([CandidateRegistered::class, CandidateValidated::class, CandidateRejected::class, PhotoRequestedAgain::class, ContestReminderD1::class] as $class) {
            $msg = (new $class($candidate))->toMessage($this->renderer());
            $this->assertLessThanOrEqual(1024, mb_strlen($msg->body), "Template {$class} too long");
        }
    }
}
