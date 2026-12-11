<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workshop_enquiries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('topic_id')->nullable()->constrained('workshop_topics')->nullOnDelete();
            $table->string('topic_name');                         // snapshot
            $table->foreignId('package_id')->nullable()->constrained('workshop_packages')->nullOnDelete();
            $table->string('duration')->nullable();               // snapshot, e.g. "Basic Workshop (1 Day)"
            $table->string('college_name');
            $table->string('institution_type', 12);               // government | private
            $table->text('address');
            $table->string('contact_person');
            $table->string('designation')->nullable();
            $table->string('email');
            $table->string('phone', 20);
            $table->unsignedInteger('students_count')->nullable();
            $table->date('preferred_date')->nullable();
            $table->text('requirements')->nullable();
            $table->string('status', 16)->default('new');         // new|contacted|quotation_sent|confirmed|declined|completed
            $table->text('admin_notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });

        Schema::create('workshop_quotations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enquiry_id')->constrained('workshop_enquiries')->restrictOnDelete();
            $table->string('quotation_no', 30)->unique();
            $table->json('items');                                // [{description, qty, rate}]
            $table->decimal('total', 12, 2)->default(0);
            $table->date('valid_until')->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 10)->default('draft');       // draft|sent|accepted|rejected
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workshop_quotations');
        Schema::dropIfExists('workshop_enquiries');
    }
};
