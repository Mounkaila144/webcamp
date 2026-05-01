<?php

namespace App\Notifications;

class ContestReminderD1 extends WhatsAppNotification
{
    public function templateKey(): string
    {
        return 'whatsapp_template_reminder_d1';
    }
}
