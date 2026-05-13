<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('beneficiaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('date_of_birth')->nullable();
            $table->string('gender')->nullable();
            $table->string('civil_status')->nullable();
            $table->string('blood_type')->nullable();
            $table->string('phone')->nullable();
            $table->string('alternative_contact')->nullable();
            $table->string('address_street')->nullable();
            $table->string('address_barangay')->nullable();
            $table->string('city')->nullable();
            $table->string('province')->nullable();
            $table->string('zip_code')->nullable();
            $table->string('social_pension_id')->nullable();
            $table->string('pwd_id')->nullable();
            $table->string('philhealth_number')->nullable();
            $table->string('national_id')->nullable();
            $table->integer('household_size')->default(1);
            $table->integer('dependents_count')->default(0);
            $table->decimal('monthly_income', 12, 2)->default(0);
            $table->string('income_source')->nullable();
            $table->string('occupation')->nullable();
            $table->string('beneficiary_category')->nullable();
            $table->text('medical_conditions')->nullable();
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_phone')->nullable();
            $table->string('emergency_contact_relationship')->nullable();
            $table->enum('status', ['pending_verification', 'active', 'suspended', 'inactive'])->default('pending_verification');
            $table->timestamp('verification_date')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users');
            $table->text('deactivation_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('beneficiaries');
    }
};
