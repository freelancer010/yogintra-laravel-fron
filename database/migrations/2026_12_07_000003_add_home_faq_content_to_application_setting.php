<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('application_setting', function (Blueprint $table) { $table->longText('home_faq_content')->nullable(); });
    }
    public function down(): void
    {
        Schema::table('application_setting', function (Blueprint $table) { $table->dropColumn('home_faq_content'); });
    }
};
