<?php

namespace App\Traits;

use App\Models\EmailTemplate;

trait EmailTemplateRenderer
{
    protected function renderTemplateIfActive(string $key, array $variables): ?array
    {
        $template = EmailTemplate::where('key', $key)->where('is_active', true)->first();
        if (!$template) {
            return null;
        }
        $renderedSubject = $this->replacePlaceholders($template->subject, $variables);
        $renderedBody = $this->replacePlaceholders($template->body, $variables);
        return [
            'subject' => $renderedSubject,
            'body' => $renderedBody,
        ];
    }

    protected function replacePlaceholders(string $text, array $variables): string
    {
        $search = [];
        $replace = [];
        foreach ($variables as $key => $value) {
            $search[] = '{{' . $key . '}}';
            $replace[] = (string) $value;
        }
        return str_replace($search, $replace, $text);
    }
}


