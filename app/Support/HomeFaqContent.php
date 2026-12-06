<?php

namespace App\Support;

class HomeFaqContent
{
    public static function defaults(): array
    {
        return [
            'heading' => 'Frequently Asked', 'highlight' => 'Questions',
            'intro' => 'Find answers to common questions about YogIntra services and programs',
            'items' => [
                ['question' => 'What is YogIntra?', 'answer' => 'YogIntra offers guided classes, wellness programmes and community events. Each option supports movement, rest and everyday wellbeing.'],
                ['question' => 'What services does YogIntra provide?', 'answer' => "Choose from:\n• Group classes (beginner to advanced)\n• Online and at-home classes\n• Private one-on-one sessions\n• Meditation and breathwork classes\n• Corporate wellness programs\n• Workshops on mindfulness and holistic living"],
                ['question' => 'Do YogIntra offer trial classes?', 'answer' => 'Many locations offer trial or introductory packages. Check current options before you book.'],
                ['question' => 'Does YogIntra trainers offer personalized programs?', 'answer' => "Yes. Instructors can tailor a plan for:\n• Flexibility and strength goals\n• Stress reduction\n• Injury recovery (non-medical guidance)\n• Lifestyle and mindfulness routines"],
                ['question' => 'How can I contact YogIntra?', 'answer' => "You can contact our team by:\n• Website contact form\n• Email\n• Phone\n• Social media channels"],
            ],
        ];
    }

    public static function fromSetting($setting): array
    {
        $saved = json_decode($setting->home_faq_content ?? '', true);
        return array_replace(self::defaults(), is_array($saved) ? array_intersect_key($saved, self::defaults()) : []);
    }
}
