<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('case_management', function (Blueprint $table) {
            $table->id();
            $table->string('case_number')->unique();
            $table->foreignId('beneficiary_id')->constrained()->onDelete('cascade');
            $table->string('case_type');
            $table->enum('status', ['open', 'in_progress', 'closed', 'referred'])->default('open');
            $table->foreignId('assigned_social_worker_id')->nullable()->constrained('users');
            $table->date('opening_date');
            $table->date('closure_date')->nullable();
            $table->enum('risk_level', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->text('intervention_plan')->nullable();
            $table->text('case_notes')->nullable();
            $table->string('referral_agency')->nullable();
            $table->text('outcome')->nullable();
            $table->decimal('progress_percentage', 5, 2)->default(0);
            $table->date('next_follow_up')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('case_management');
    }
};
