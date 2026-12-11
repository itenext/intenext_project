<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->timestamp('email_verified_at')->nullable()->after('email');
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->restrictOnDelete();
            $table->foreignId('course_id')->constrained()->restrictOnDelete();
            $table->foreignId('enrollment_id')->nullable()->constrained()->nullOnDelete();
            $table->string('razorpay_order_id', 40)->nullable()->unique();
            $table->string('razorpay_payment_id', 40)->nullable()->unique();
            $table->string('receipt', 40)->nullable();
            // The fee when the order was created. Always taken from the database, never from the browser.
            $table->decimal('amount', 10, 2);
            $table->string('currency', 3)->default('INR');
            // created, paid, refunded
            $table->string('status', 12)->default('created')->index();
            $table->string('failure_reason')->nullable();
            $table->timestamp('terms_accepted_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('refunded_at')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->index(['student_id', 'course_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');

        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn('email_verified_at');
        });
    }
};
