<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Grievance extends Model
{
    use HasFactory;

    protected $fillable = [
        'beneficiary_id', 'complaint_type', 'description', 'evidence_path', 'status',
        'submitted_date', 'assigned_investigator', 'investigation_notes', 'resolution_date',
        'resolution_action',
    ];

    protected function casts(): array
    {
        return [
            'submitted_date' => 'datetime',
            'resolution_date' => 'date',
        ];
    }

    public function beneficiary()
    {
        return $this->belongsTo(Beneficiary::class);
    }

    public function assignedInvestigator()
    {
        return $this->belongsTo(User::class, 'assigned_investigator');
    }
}
