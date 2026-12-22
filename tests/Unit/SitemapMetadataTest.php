<?php

use App\Http\Controllers\SitemapController;

uses(Tests\TestCase::class);

test('sitemap only includes lastmod when a modification date is known', function () {
    $format = new ReflectionMethod(SitemapController::class, 'formatUrl');
    $controller = new SitemapController();
    $withoutDate = $format->invoke($controller, 'https://example.test/a');
    $withDate = $format->invoke($controller, 'https://example.test/b', '0.8', '2025-01-02T10:00:00+00:00');

    expect($withoutDate['lastmod'])->toBeNull();
    expect($withDate['lastmod'])->toBe('2025-01-02T10:00:00+00:00');

    $xml = view('sitemap.xml', ['urls' => [$withoutDate, $withDate]])->render();
    expect(substr_count($xml, '<lastmod>'))->toBe(1);
    expect($xml)->toContain('<lastmod>2025-01-02T10:00:00+00:00</lastmod>');
});
