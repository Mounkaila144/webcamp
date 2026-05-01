<?php

namespace App\Notifications;

class CandidateValidated extends WhatsAppNotification
{
    public function templateKey(): string
    {
        return 'whatsapp_template_validated';
    }
}
