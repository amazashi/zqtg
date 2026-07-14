<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique();
            $table->string('email')->nullable()->unique();
            $table->string('password');
            $table->string('role')->default('editor'); // admin | editor
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        Schema::create('channels', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_id')->default(0)->index();
            $table->string('name', 100);
            $table->string('slug', 120)->nullable()->unique();
            $table->unsignedTinyInteger('type')->default(2); // 1 overview 2 list 3 single 4 link
            $table->string('template', 50)->nullable();
            $table->integer('sort')->default(0);
            $table->boolean('is_nav')->default(false);
            $table->boolean('is_show')->default(true);
            $table->string('external_url', 500)->nullable();
            $table->string('seo_title', 200)->nullable();
            $table->string('seo_keywords', 200)->nullable();
            $table->string('seo_desc', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('channel_id')->constrained('channels')->cascadeOnDelete();
            $table->string('title', 300);
            $table->string('subtitle', 300)->nullable();
            $table->string('summary', 500)->nullable();
            $table->string('cover', 500)->nullable();
            $table->mediumText('content')->nullable();
            $table->string('source', 100)->nullable();
            $table->string('author', 50)->nullable();
            $table->string('editor', 50)->nullable();
            $table->string('external_url', 500)->nullable();
            $table->boolean('is_top')->default(false);
            $table->boolean('is_slide')->default(false);
            $table->boolean('is_banner')->default(false);
            $table->unsignedInteger('hits')->default(0);
            $table->unsignedTinyInteger('status')->default(1); // 0 draft 1 published 2 offline
            $table->timestamp('published_at')->nullable()->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['channel_id', 'status', 'published_at']);
        });

        Schema::create('article_attaches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')->constrained('articles')->cascadeOnDelete();
            $table->string('name', 200);
            $table->string('url', 500);
            $table->unsignedBigInteger('size')->default(0);
            $table->integer('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200)->nullable();
            $table->string('image', 500);
            $table->string('link', 500)->nullable();
            $table->string('position', 50)->default('home_banner'); // home_banner | home_focus | campus_photo | shortcut
            $table->integer('sort')->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        Schema::create('friend_links', function (Blueprint $table) {
            $table->id();
            $table->string('group_code', 50); // central city resource school other image
            $table->string('title', 200);
            $table->string('url', 500);
            $table->string('logo', 500)->nullable();
            $table->integer('sort')->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        Schema::create('site_configs', function (Blueprint $table) {
            $table->string('k', 50)->primary();
            $table->text('v')->nullable();
        });

        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });

        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration');
        });

        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('cache_locks');
        Schema::dropIfExists('cache');
        Schema::dropIfExists('site_configs');
        Schema::dropIfExists('friend_links');
        Schema::dropIfExists('banners');
        Schema::dropIfExists('article_attaches');
        Schema::dropIfExists('articles');
        Schema::dropIfExists('channels');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
