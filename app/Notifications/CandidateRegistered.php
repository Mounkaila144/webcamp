<?php

namespace App\Notifications;

class CandidateRegistered extends WhatsAppNotification
{
    public function templateKey(): string
    {
        return 'whatsapp_template_registered';
    }
}
