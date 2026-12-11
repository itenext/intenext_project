<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('timing')->nullable();               // e.g. Mon-Fri, 10 AM - 12 PM
            $table->unsignedSmallInteger('seats')->nullable();  // khali = limit nahi
            $table->decimal('fee', 10, 2)->nullable();          // khali = course ki fee
            $table->string('status', 12)->default('open');      // open|full|running|completed|cancelled
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['course_id', 'status', 'is_active']);
        });

        Schema::create('training_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->restrictOnDelete();
            $table->foreignId('batch_id')->nullable()->constrained('training_batches')->nullOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 20);
            $table->string('city')->nullable();
            $table->string('qualification')->nullable();
            $table->text('message')->nullable();
            $table->string('status', 12)->default('new');       // new|contacted|admitted|waitlisted|rejected|dropped
            $table->text('admin_notes')->nullable();
            $table->timestamp('admitted_at')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['course_id', 'email']);
        });

        Schema::create('training_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('training_batches')->cascadeOnDelete();
            $table->foreignId('application_id')->constrained('training_applications')->cascadeOnDelete();
            $table->date('date');
            $table->string('status', 10);                       // present|absent|leave
            $table->timestamps();

            $table->unique(['application_id', 'date']);
            $table->index(['batch_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_attendances');
        Schema::dropIfExists('training_applications');
        Schema::dropIfExists('training_batches');
    }
};
