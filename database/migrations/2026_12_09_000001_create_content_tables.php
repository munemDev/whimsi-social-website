<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');                 // page H1
            $table->string('nav_title');             // menu / footer label
            $table->string('short_title');           // homepage accordion title
            $table->string('category')->default('organic'); // organic | paid
            $table->string('tagline')->nullable();   // e.g. "Insights over instincts."
            $table->text('summary')->nullable();
            $table->json('deliverables')->nullable();
            $table->string('icon')->nullable();
            $table->string('illustration')->nullable();
            $table->string('card_image')->nullable();
            $table->boolean('is_featured')->default(false); // homepage accordion
            $table->json('blocks')->nullable();      // ordered page blocks
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 320)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('case_studies', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('client_name');
            $table->string('title');
            $table->string('industry');
            $table->string('category_tag')->nullable();
            $table->text('summary')->nullable();
            $table->string('card_metric_value')->nullable();
            $table->string('card_metric_label')->nullable();
            $table->string('card_image')->nullable();
            $table->string('logo')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('video')->nullable();
            $table->string('video_poster')->nullable();
            $table->boolean('is_concept')->default(true);
            $table->text('challenge')->nullable();
            $table->text('strategy')->nullable();
            $table->text('execution')->nullable();
            $table->json('results')->nullable();     // [{value,label}]
            $table->json('services')->nullable();    // service slugs
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 320)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('case_study_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_study_id')->constrained()->cascadeOnDelete();
            $table->string('type')->default('image'); // image | video
            $table->string('path');
            $table->string('alt')->nullable();
            $table->string('caption')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('industries', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('icon')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->text('quote');
            $table->string('author_name');
            $table->string('author_title')->nullable();
            $table->string('company');
            $table->string('logo')->nullable();
            $table->string('result_value')->nullable();
            $table->string('result_label')->nullable();
            $table->string('platform')->nullable();
            $table->foreignId('case_study_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_placeholder')->default(false);
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('group')->index(); // home | services | contact | service:{slug}
            $table->string('question');
            $table->text('answer');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role');
            $table->string('photo')->nullable();
            $table->text('bio')->nullable();
            $table->boolean('is_placeholder')->default(false);
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('first_name', 80);
            $table->string('last_name', 80);
            $table->string('email');
            $table->string('phone', 40)->nullable();
            $table->string('company', 150)->nullable();
            $table->string('website')->nullable();
            $table->string('service')->nullable();
            $table->string('budget', 40);
            $table->text('message')->nullable();
            $table->boolean('consent')->default(false);
            $table->string('source_page')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 512)->nullable();
            $table->string('status')->default('new');
            $table->timestamp('admin_notified_at')->nullable();
            $table->timestamp('acknowledged_at')->nullable();
            $table->text('mail_error')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inquiries');
        Schema::dropIfExists('team_members');
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('industries');
        Schema::dropIfExists('case_study_media');
        Schema::dropIfExists('case_studies');
        Schema::dropIfExists('services');
    }
};
