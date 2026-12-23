<?php

use Illuminate\Support\Facades\Blade;

uses(Tests\TestCase::class);

test('trainer education keeps backend text and escapes markup', function () {
    $source = file_get_contents(resource_path('views/front/trainer/profile.blade.php'));
    preg_match('/<p class="education-text">(.*?)<\/p>/s', $source, $matches);
    expect($matches)->toHaveCount(2);

    $html = Blade::render($matches[0], ['trainer' => ['Education' => "MSc Yoga\nRYT-200 <script>alert(1)</script>"]]);
    expect($html)->toContain("MSc Yoga\nRYT-200 &lt;script&gt;alert(1)&lt;/script&gt;");
    expect($html)->not->toContain('<script>');
});
