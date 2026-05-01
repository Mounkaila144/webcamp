<?php

namespace App\Notifications;

use App\Models\Candidate;
use App\Services\Notifications\NotificationMessage;
use App\Services\Templates\WhatsAppTemplateRenderer;

abstract class WhatsAppNotification
{
    public function __construct(public Candidate $candidate)
    {
    }

    abstract public function templateKey(): string;

    /**
     * @return array<string, string|int|null>
     */
    public function context(): array
    {
        return [
            'prenom'          => $this->candidate->first_name,
            'nom'             => $this->candidate->last_name,
            'url_profile'     => $this->candidate->profile_url,
            'url_inscription' => url('/inscription'),
            'lieu'            => 'Niamey',
            'reason'          => (string) $this->candidate->rejected_reason,
        ];
    }

    public function toMessage(WhatsAppTemplateRenderer $renderer): NotificationMessage
    {
        $body = $renderer->render($this->templateKey(), $this->context());

        return new NotificationMessage(
            recipient: $this->candidate->phone,
            body: $body,
            template: $this->templateKey(),
            context: $this->context(),
        );
    }
}
