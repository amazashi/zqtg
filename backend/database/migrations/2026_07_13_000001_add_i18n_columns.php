<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('channels', function (Blueprint $table) {
            $table->string('name_en', 100)->nullable()->after('name');
        });

        Schema::table('articles', function (Blueprint $table) {
            $table->string('title_en', 300)->nullable()->after('title');
            $table->string('subtitle_en', 300)->nullable()->after('subtitle');
            $table->string('summary_en', 500)->nullable()->after('summary');
            $table->mediumText('content_en')->nullable()->after('content');
        });

        Schema::table('banners', function (Blueprint $table) {
            $table->string('title_en', 200)->nullable()->after('title');
        });

        Schema::table('friend_links', function (Blueprint $table) {
            $table->string('title_en', 200)->nullable()->after('title');
        });
    }

    public function down(): void
    {
        Schema::table('channels', function (Blueprint $table) {
            $table->dropColumn('name_en');
        });
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn(['title_en', 'subtitle_en', 'summary_en', 'content_en']);
        });
        Schema::table('banners', function (Blueprint $table) {
            $table->dropColumn('title_en');
        });
        Schema::table('friend_links', function (Blueprint $table) {
            $table->dropColumn('title_en');
        });
    }
};
