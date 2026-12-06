<?php

namespace App\Support;

class HomeGuidanceContent
{
    public static function defaults(): array
    {
        return [
            'eyebrow' => 'Thoughtful, personal support', 'heading' => 'Guidance for Your', 'highlight' => 'Practice',
            'intro' => 'A knowledgeable instructor can help you understand core techniques, develop appropriate movement patterns, and build a practice suited to your current experience.',
            'focus' => 'Our instructors can help you focus on:',
            'bullets' => "Foundations and mindful movement\nPosture and alignment\nBreathing practices\nFlexibility and mobility\nStrength-building movements\nRelaxation techniques\nWellness and mindfulness\nBuilding consistent habits",
            'footer' => 'Whether you are getting started or continuing an established practice, the right guidance can make each session more structured, purposeful, and personal.',
            'reviewed_date' => '2026-09-20',
            'note' => 'Wellness information is for general education only and is not a substitute for medical advice. Please consult a qualified healthcare professional before starting a new exercise practice, especially if you have an injury, health condition, or are pregnant.',
            'link_text' => 'Read Editorial Policy', 'link' => '/editorial-policy',
        ];
    }

    public static function fromSetting($setting): array
    {
        $saved = json_decode($setting->home_guidance_content ?? '', true);
        return array_replace(self::defaults(), is_array($saved) ? array_intersect_key($saved, self::defaults()) : []);
    }
}
