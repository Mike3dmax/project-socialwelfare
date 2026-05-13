<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('program_type');
            $table->text('eligibility_criteria')->nullable();
            $table->enum('assistance_type', ['cash', 'in-kind', 'both'])->default('cash');
            $table->decimal('max_amount', 12, 2)->nullable();
            $table->decimal('total_budget', 14, 2)->default(0);
            $table->decimal('remaining_budget', 14, 2)->default(0);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
