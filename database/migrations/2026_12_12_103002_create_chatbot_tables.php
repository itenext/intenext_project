<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chatbot_faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question', 200);
            $table->text('keywords');                 // comma separated, lower case
            $table->text('answer');
            $table->string('link_label', 60)->nullable();
            $table->string('link_url', 255)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('times_shown')->default(0);
            $table->timestamps();
        });

        Schema::create('chatbot_unanswered', function (Blueprint $table) {
            $table->id();
            $table->string('text', 200)->unique();    // short question text only: no IP, name or phone
            $table->unsignedInteger('times_asked')->default(1);
            $table->timestamp('last_asked_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chatbot_unanswered');
        Schema::dropIfExists('chatbot_faqs');
    }
};
