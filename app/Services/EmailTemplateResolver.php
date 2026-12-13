<?php

namespace App\Services;

use App\Models\EmailTemplateMapping;
use Illuminate\Support\Facades\Blade;

class EmailTemplateResolver
{
    public function resolve(string $emailType, array $data = []): ?string
    {
        $mapping = EmailTemplateMapping::with('template')
            ->where('email_type', $emailType)
            ->first();

        $template = $mapping?->template;

        if (
            ! $template ||
            $template->status !== 'active' ||
            blank($template->content)
        ) {
            return null;
        }

        try {
            return Blade::render($template->content, $data);
        } catch (\Exception $e) {
            \Log::error('Email template render failed: ' . $e->getMessage());
            return $template->content; // fallback to raw
        }
    }
}