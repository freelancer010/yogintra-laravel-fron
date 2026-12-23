<?php

use App\Http\Controllers\Admin\BlogController;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

uses(Tests\TestCase::class);

test('updating a blog title preserves its existing slug even if a slug is submitted', function () {
    config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
    DB::purge('sqlite');
    Schema::create('blog_category', function (Blueprint $table) {
        $table->increments('id');
    });
    Schema::create('blog', function (Blueprint $table) {
        $table->increments('blog_id');
        foreach (['blog_title', 'blog_slug', 'blog_author', 'blog_short_description', 'blog_meta_keywords', 'blog_meta_description', 'blog_image_alt', 'blog_image_title', 'blog_content', 'blog_image'] as $column) {
            $table->text($column)->nullable();
        }
        $table->integer('blog_category');
    });
    DB::table('blog_category')->insert(['id' => 1]);
    DB::table('blog')->insert(['blog_id' => 1, 'blog_title' => 'Original title', 'blog_slug' => 'original-url', 'blog_category' => 1]);

    $request = Request::create('/admin/blog/update/1', 'POST', [
        'blog_title' => 'Updated title', 'blog_slug' => 'forged-slug', 'blog_category' => 1,
    ]);
    (new BlogController())->update($request, 1);

    $blog = DB::table('blog')->where('blog_id', 1)->first();
    expect($blog->blog_title)->toBe('Updated title');
    expect($blog->blog_slug)->toBe('original-url');
});
