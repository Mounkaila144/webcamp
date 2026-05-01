<?php

namespace App\Notifications;

class PhotoRequestedAgain extends WhatsAppNotification
{
    public function templateKey(): string
    {
        return 'whatsapp_template_photo_requested';
    }
}
