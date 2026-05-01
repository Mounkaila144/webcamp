<?php

namespace App\Services\Templates;

use App\Services\Settings\SettingsRepository;

class WhatsAppTemplateRenderer
{
    private const MAX_LENGTH = 1024;

    public function __construct(private readonly SettingsRepository $settings)
    {
    }

    /**
     * @param array<string, string|int|null> $context
     */
    public function render(string $templateKey, array $context): string
    {
        $template = (string) $this->settings->get($templateKey, $this->defaultFor($templateKey));

        $rendered = preg_replace_callback(
            '/\{(\w+)\}/',
            function (array $m) use ($context): string {
                return (string) ($context[$m[1]] ?? '');
            },
            $template,
        ) ?? '';

        return mb_substr($rendered, 0, self::MAX_LENGTH);
    }

    private function defaultFor(string $key): string
    {
        return match ($key) {
            'whatsapp_template_registered' =>
                "Bienvenue {prenom} sur WebCamp 2026 ! 🎉\nVoici ton lien personnel : {url_profile}\nPartage-le pour grimper au top du classement.\n— PTR Niger",
            'whatsapp_template_validated' =>
                "Bonne nouvelle {prenom} ! Ton inscription à WebCamp 2026 est validée. ✅\nContinue à faire campagne : {url_profile}",
            'whatsapp_template_rejected' =>
                "{prenom}, malheureusement ton inscription à WebCamp 2026 n'a pas pu être validée.\nMotif : {reason}\nPour toute question : +227 70 21 21 12",
            'whatsapp_template_photo_requested' =>
                "{prenom}, on a besoin d'une photo plus claire pour ton profil WebCamp 2026.\nRe-soumets ton inscription ici : {url_inscription}\n(Tu garderas tes votes actuels.)",
            'whatsapp_template_reminder_d1' =>
                "Demain c'est le grand jour ! 🚀\nWebCamp 2026 commence à 9h00 à {lieu}.\nN'oublie pas ton ordi portable, ton chargeur, et ta motivation.\nÀ demain !",
            default => '',
        };
    }
}
