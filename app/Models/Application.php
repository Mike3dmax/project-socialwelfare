<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'beneficiary_id', 'program_id', 'application_number', 'reason_for_assistance',
        'previous_assistance', 'signature', 'status', 'submitted_date', 'reviewed_by',
        'reviewed_date', 'interview_date', 'interview_notes', 'assessment_notes',
        'approved_date', 'approved_amount', 'rejection_reason', 'additional_requirements',
    ];

    protected function casts(): array
    {
        return [
            'submitted_date' => 'datetime',
            'reviewed_date' => 'datetime',
            'interview_date' => 'datetime',
            'approved_date' => 'datetime',
            'approved_amount' => 'decimal:2',
        ];
    }

    public function beneficiary()
    {
        return $this->belongsTo(Beneficiary::class);
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function reviewedBy()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function assistanceDistribution()
    {
        return $this->hasOne(AssistanceDistribution::class);
    }
}
