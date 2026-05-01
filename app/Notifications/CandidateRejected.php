<?php

namespace App\Notifications;

class CandidateRejected extends WhatsAppNotification
{
    public function templateKey(): string
    {
        return 'whatsapp_template_rejected';
    }
}
