<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone', 20)->nullable();
            $table->string('password');
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('student_password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('learning_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            // video (YouTube/Vimeo link), text (markdown) or file (private PDF)
            $table->string('type', 10);
            $table->longText('body')->nullable();
            $table->string('video_url')->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['course_id', 'is_active', 'sort_order']);
        });

        Schema::create('quiz_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->text('question');
            $table->json('options');
            $table->unsignedTinyInteger('correct_index');
            $table->text('explanation')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['course_id', 'is_active']);
        });

        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->restrictOnDelete();
            // A course with enrolments can never be deleted, only unpublished.
            $table->foreignId('course_id')->constrained()->restrictOnDelete();
            // active, expired, cancelled
            $table->string('status', 12)->default('active');
            // manual (given by an admin) or payment (after a verified online payment)
            $table->string('source', 12)->default('manual');
            // The fee at the time of purchase. Empty for manual access.
            $table->decimal('amount_paid', 10, 2)->nullable();
            $table->foreignId('granted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('access_expires_at')->nullable();
            $table->timestamp('passed_at')->nullable();
            $table->unsignedTinyInteger('best_score')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'course_id']);
            $table->index('status');
        });

        Schema::create('quiz_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained()->cascadeOnDelete();
            // Snapshot of the questions served in this attempt (id, question, options, correct_index, explanation).
            $table->json('questions');
            $table->json('answers')->nullable();
            $table->unsignedSmallInteger('correct_count')->default(0);
            $table->unsignedSmallInteger('total')->default(0);
            $table->unsignedTinyInteger('score_percent')->nullable();
            $table->boolean('passed')->default(false);
            $table->timestamp('started_at');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->index(['enrollment_id', 'submitted_at']);
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->unsignedSmallInteger('quiz_time_limit_minutes')->nullable()->after('pass_percentage');
            // Empty means unlimited attempts. Default is 3.
            $table->unsignedTinyInteger('quiz_max_attempts')->nullable()->default(3)->after('quiz_time_limit_minutes');
            // Empty means every active question is asked.
            $table->unsignedSmallInteger('quiz_question_count')->nullable()->after('quiz_max_attempts');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['quiz_time_limit_minutes', 'quiz_max_attempts', 'quiz_question_count']);
        });

        Schema::dropIfExists('quiz_attempts');
        Schema::dropIfExists('enrollments');
        Schema::dropIfExists('quiz_questions');
        Schema::dropIfExists('learning_materials');
        Schema::dropIfExists('student_password_reset_tokens');
        Schema::dropIfExists('students');
    }
};
