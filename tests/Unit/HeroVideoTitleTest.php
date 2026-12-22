<?php

use App\Http\Controllers\Admin\FrontSettingController;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

uses(Tests\TestCase::class);

test('video title is saved independently from the visible heading', function () {
    config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
    DB::purge('sqlite');
    Schema::create('application_setting', function (Blueprint $table) {
        $table->increments('app_id');
        foreach (['hero_media_type', 'hero_video', 'hero_video_title', 'hero_video_description', 'hero_video_heading', 'hero_video_sub_heading', 'hero_video_btn_name', 'hero_video_btn_link', 'hero_video_text_direction'] as $column) {
            $table->string($column)->nullable();
        }
        $table->integer('hero_video_duration')->nullable();
    });
    DB::table('application_setting')->insert(['app_id' => 1, 'hero_video' => 'uploads/video.webm']);

    $controller = new FrontSettingController();
    $controller->updateHeroMedia(Request::create('/admin/front-setting/hero-media', 'PUT', [
        'hero_media_type' => 'video', 'hero_video_title' => 'A separate video title',
        'hero_video_heading' => 'Our visible heading', 'hero_video_text_direction' => 'left',
    ]));
    $setting = DB::table('application_setting')->first();
    expect($setting->hero_video_title)->toBe('A separate video title');
    expect($setting->hero_video_heading)->toBe('Our visible heading');

    $controller->updateHeroMedia(Request::create('/admin/front-setting/hero-media', 'PUT', [
        'hero_media_type' => 'video', 'hero_video_heading' => 'Updated heading',
        'hero_video_text_direction' => 'left',
    ]));
    expect(DB::table('application_setting')->first()->hero_video_title)->toBe('A separate video title');
});
