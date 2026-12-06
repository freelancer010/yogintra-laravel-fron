<?php

namespace App\Support;

class HomeStartContent
{
    public static function defaults(): array
    {
        return [
            'eyebrow' => 'Start with confidence', 'heading' => 'A clear way to begin',
            'intro' => 'YogIntra helps you choose a class that suits your schedule, experience and goals. Start gently, ask questions and build a routine that feels sustainable.',
            'guidance_title' => 'Guidance you can trust',
            'guidance_text' => 'Our instructors support safe, steady progress. They can explain movement, offer simpler options and help you practise with confidence.',
            'guidance_link_text' => 'Meet our instructors', 'guidance_link' => '/trainers',
            'classes_title' => 'Classes for real life',
            'classes_bullets' => "Beginner-friendly group sessions\nPrivate classes at home or online\nBreathwork, meditation and wellness support\nWorkshops and teacher-training programmes",
            'options_title' => 'Find a suitable option',
            'options_text' => 'Explore classes, centres and wellness services in your area. If you are unsure where to start, our team can help you choose the right format.',
            'options_link_text' => 'Explore centres and services', 'options_link' => '/yoga-center',
        ];
    }

    public static function fromSetting($setting): array
    {
        $saved = json_decode($setting->home_start_content ?? '', true);
        return array_replace(self::defaults(), is_array($saved) ? array_intersect_key($saved, self::defaults()) : []);
    }
}
