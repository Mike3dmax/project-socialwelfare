<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BudgetAllocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'fiscal_year', 'program_id', 'allocated_amount', 'utilized_amount', 'remaining_amount',
    ];

    protected function casts(): array
    {
        return [
            'fiscal_year' => 'integer',
            'allocated_amount' => 'decimal:2',
            'utilized_amount' => 'decimal:2',
            'remaining_amount' => 'decimal:2',
        ];
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }
}
