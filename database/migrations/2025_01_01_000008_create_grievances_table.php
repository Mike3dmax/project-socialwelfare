<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grievances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('beneficiary_id')->constrained()->onDelete('cascade');
            $table->string('complaint_type');
            $table->text('description');
            $table->string('evidence_path')->nullable();
            $table->enum('status', ['submitted', 'under_investigation', 'resolved', 'dismissed'])->default('submitted');
            $table->timestamp('submitted_date')->useCurrent();
            $table->foreignId('assigned_investigator')->nullable()->constrained('users');
            $table->text('investigation_notes')->nullable();
            $table->date('resolution_date')->nullable();
            $table->text('resolution_action')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grievances');
    }
};
