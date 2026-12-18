<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * All application tables for Dr. Zohaib's website.
 * Written to be compatible with MySQL 8 (production) and SQLite (tests).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_admin')->default(false)->after('password');
        });

        Schema::create('service_categories', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug', 120)->unique();
            $table->string('h1')->nullable();
            $table->string('urdu_title')->nullable();
            $table->string('kicker')->nullable();
            $table->string('icon', 40)->default('knee');
            $table->text('summary')->nullable();      // card text on homepage / treatments index
            $table->text('intro')->nullable();        // page introduction
            $table->text('ur_summary')->nullable();   // Urdu "In short" box
            $table->string('who_heading')->nullable();
            $table->json('who')->nullable();          // "when to get checked" list
            $table->json('options')->nullable();      // [{title, text}] overview of care in this area
            $table->json('steps')->nullable();        // [{title, text}]
            $table->string('image_path')->nullable();
            $table->string('image_alt')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->index(['is_published', 'sort_order']);
        });

        Schema::create('procedures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_category_id')->constrained()->restrictOnDelete();
            $table->string('title');
            $table->string('slug', 120);
            $table->string('h1')->nullable();
            $table->string('kicker')->nullable();
            $table->string('urdu_title')->nullable();
            $table->string('icon', 40)->default('knee');
            $table->text('summary')->nullable();
            $table->text('ur_summary')->nullable();
            $table->string('who_heading')->nullable();
            $table->json('who')->nullable();       // list of strings
            $table->json('options')->nullable();   // [{title, text}]
            $table->json('steps')->nullable();     // [{title, text}]
            $table->json('risks')->nullable();     // list of strings
            $table->longText('body')->nullable();  // optional extra content (Markdown)
            $table->string('image_path')->nullable();
            $table->string('image_alt')->nullable();
            $table->date('medically_reviewed_at')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->unique(['service_category_id', 'slug']);
            $table->index(['is_published', 'sort_order']);
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('key', 40)->unique();      // home, about, treatments, international, patient-guide, blog, contact
            $table->string('title');
            $table->string('slug', 120)->unique();
            $table->string('h1')->nullable();
            $table->text('intro')->nullable();
            $table->json('content')->nullable();      // editable page sections (e.g. homepage copy)
            $table->string('image_path')->nullable();
            $table->string('image_alt')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug', 160)->unique();
            $table->string('category', 80)->nullable();
            $table->text('excerpt')->nullable();
            $table->longText('body')->nullable();      // Markdown
            $table->string('image_path')->nullable();
            $table->string('image_alt')->nullable();
            $table->string('author_name')->default('Dr. Zohaib Nadeem Sial');
            $table->date('medically_reviewed_at')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->index(['is_published', 'published_at']);
        });

        Schema::create('post_procedure', function (Blueprint $table) {
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            $table->foreignId('procedure_id')->constrained()->cascadeOnDelete();
            $table->primary(['post_id', 'procedure_id']);
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->nullableMorphs('faqable');        // null = general FAQ
            $table->string('question');
            $table->text('answer');
            $table->string('ur_question')->nullable();
            $table->text('ur_answer')->nullable();
            $table->boolean('show_on_home')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('procedure_id')->nullable()->constrained()->nullOnDelete();
            $table->string('patient_name', 120);
            $table->string('location', 120)->nullable();
            $table->string('treatment_label', 120)->nullable();
            $table->text('before_text')->nullable();
            $table->text('quote');
            $table->text('after_text')->nullable();
            $table->string('video_url')->nullable();
            $table->boolean('consent_confirmed')->default(false);
            $table->boolean('is_approved')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('type', 30);                    // consultation_call | symptom_callback | contact
            $table->string('name', 120);
            $table->string('phone', 30);
            $table->string('email')->nullable();
            $table->string('concern', 80)->nullable();
            $table->string('patient_type', 20)->nullable(); // local | travel | abroad
            $table->string('preferred_day', 20)->nullable();
            $table->string('preferred_time', 20)->nullable();
            $table->string('city', 80)->nullable();
            $table->string('country', 80)->nullable();
            $table->text('message')->nullable();
            $table->string('source_page')->nullable();
            $table->string('status', 20)->default('new');  // new | contacted | booked | closed
            $table->text('admin_notes')->nullable();
            $table->timestamp('contacted_at')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 80)->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role')->nullable();
            $table->string('address')->nullable();
            $table->string('city', 80)->default('Faisalabad');
            $table->string('days')->nullable();
            $table->string('hours')->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('map_query')->nullable();
            $table->string('image_path')->nullable();
            $table->string('image_alt')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('seo_meta', function (Blueprint $table) {
            $table->id();
            $table->morphs('seoable');
            $table->string('meta_title', 160)->nullable()->unique();
            $table->string('meta_description', 320)->nullable()->unique();
            $table->string('canonical_url')->nullable();
            $table->string('og_title', 160)->nullable();
            $table->string('og_image_path')->nullable();
            $table->boolean('robots_index')->default(true);
            $table->boolean('robots_follow')->default(true);
            $table->timestamps();
            $table->unique(['seoable_type', 'seoable_id']);
        });

        Schema::create('redirects', function (Blueprint $table) {
            $table->id();
            $table->string('from_path')->unique();
            $table->string('to_path');
            $table->unsignedSmallInteger('status_code')->default(301);
            $table->unsignedInteger('hits')->default(0);
            $table->timestamp('last_hit_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['redirects', 'seo_meta', 'locations', 'settings', 'enquiries', 'testimonials', 'faqs',
                  'post_procedure', 'posts', 'pages', 'procedures', 'service_categories'] as $t) {
            Schema::dropIfExists($t);
        }
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('is_admin'));
    }
};
