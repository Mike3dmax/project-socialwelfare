<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assistance_distributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained()->onDelete('cascade');
            $table->date('release_date');
            $table->decimal('amount', 12, 2);
            $table->string('distribution_method');
            $table->string('reference_number')->nullable();
            $table->foreignId('released_by')->constrained('users');
            $table->string('beneficiary_signature_path')->nullable();
            $table->string('photo_proof_path')->nullable();
            $table->string('receipt_number')->nullable();
            $table->text('items_distributed')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assistance_distributions');
    }
};
