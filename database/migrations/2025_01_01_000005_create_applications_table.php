<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('beneficiary_id')->constrained()->onDelete('cascade');
            $table->foreignId('program_id')->constrained()->onDelete('cascade');
            $table->string('application_number')->unique();
            $table->text('reason_for_assistance');
            $table->text('previous_assistance')->nullable();
            $table->text('signature')->nullable();
            $table->enum('status', ['draft', 'submitted', 'under_review', 'interview_scheduled', 'approved', 'rejected', 'completed'])->default('draft');
            $table->timestamp('submitted_date')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users');
            $table->timestamp('reviewed_date')->nullable();
            $table->timestamp('interview_date')->nullable();
            $table->text('interview_notes')->nullable();
            $table->text('assessment_notes')->nullable();
            $table->timestamp('approved_date')->nullable();
            $table->decimal('approved_amount', 12, 2)->nullable();
            $table->text('rejection_reason')->nullable();
            $table->text('additional_requirements')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
