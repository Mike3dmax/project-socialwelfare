<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CaseManagement extends Model
{
    use HasFactory;

    protected $table = 'case_management';

    protected $fillable = [
        'case_number', 'beneficiary_id', 'case_type', 'status', 'assigned_social_worker_id',
        'opening_date', 'closure_date', 'risk_level', 'intervention_plan', 'case_notes',
        'referral_agency', 'outcome', 'progress_percentage', 'next_follow_up',
    ];

    protected function casts(): array
    {
        return [
            'opening_date' => 'date',
            'closure_date' => 'date',
            'next_follow_up' => 'date',
            'risk_level' => 'string',
            'progress_percentage' => 'decimal:2',
        ];
    }

    public function beneficiary()
    {
        return $this->belongsTo(Beneficiary::class);
    }

    public function assignedSocialWorker()
    {
        return $this->belongsTo(User::class, 'assigned_social_worker_id');
    }
}
