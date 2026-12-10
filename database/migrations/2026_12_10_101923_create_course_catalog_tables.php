<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            // certification (online, bought by students) or training (offline, applied for)
            $table->string('type', 20);
            $table->string('title');
            $table->string('slug');
            $table->string('icon', 50)->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('short_description', 300)->nullable();
            $table->longText('overview')->nullable();
            $table->json('what_you_learn')->nullable();
            $table->longText('syllabus')->nullable();
            $table->json('skills')->nullable();
            $table->json('projects')->nullable();
            $table->text('eligibility')->nullable();
            $table->string('duration', 60)->nullable();
            $table->decimal('fee', 10, 2)->nullable();
            $table->string('fee_note', 100)->nullable();
            // Pass mark for the assessment (certification only). Default is an assumption; editable per course.
            $table->unsignedTinyInteger('pass_percentage')->default(60);
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->string('meta_title', 160)->nullable();
            $table->string('meta_description', 320)->nullable();
            $table->timestamps();

            $table->unique(['type', 'slug']);
            $table->index(['type', 'is_active', 'sort_order']);
        });

        Schema::create('workshop_topics', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('icon', 50)->nullable();
            $table->string('short_description', 300)->nullable();
            $table->longText('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('workshop_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('duration_label', 60);
            $table->decimal('starting_fee', 10, 2)->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workshop_packages');
        Schema::dropIfExists('workshop_topics');
        Schema::dropIfExists('courses');
    }
};
