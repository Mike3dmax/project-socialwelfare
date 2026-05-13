<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Program extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'program_type', 'eligibility_criteria', 'assistance_type',
        'max_amount', 'total_budget', 'remaining_budget', 'start_date', 'end_date', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
            'total_budget' => 'decimal:2',
            'remaining_budget' => 'decimal:2',
            'max_amount' => 'decimal:2',
        ];
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function budgetAllocations()
    {
        return $this->hasMany(BudgetAllocation::class);
    }

    public function isExpired(): bool
    {
        return $this->end_date !== null && $this->end_date < now()->toDateString();
    }
}
