<?php

namespace App\Traits;

use App\Models\EmailTemplate;

trait EmailTemplateHelper
{
    protected function renderEmailTemplateOrDefault(string $key, string $defaultSubject, string $defaultHtml, array $variables): array
    {
        $template = EmailTemplate::where('key', $key)->where('is_active', true)->first();
        if ($template) {
            $subject = $template->subject ?: $defaultSubject;
            $body = $this->replacePlaceholders($template->body, $variables);
            return [$subject, $body];
        }
        $subject = $defaultSubject;
        $body = $this->replacePlaceholders($defaultHtml, $variables);
        return [$subject, $body];
    }

    protected function replacePlaceholders(string $content, array $variables): string
    {
        $replaced = $content;
        foreach ($variables as $key => $value) {
            $replaced = str_replace('{{'.$key.'}}', (string) $value, $replaced);
        }
        return $replaced;
    }
}


