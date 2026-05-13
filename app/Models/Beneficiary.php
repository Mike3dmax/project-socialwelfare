<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Beneficiary extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'date_of_birth', 'gender', 'civil_status', 'blood_type',
        'phone', 'alternative_contact', 'address_street', 'address_barangay',
        'city', 'province', 'zip_code', 'social_pension_id', 'pwd_id',
        'philhealth_number', 'national_id', 'household_size', 'dependents_count',
        'monthly_income', 'income_source', 'occupation', 'beneficiary_category',
        'medical_conditions', 'emergency_contact_name', 'emergency_contact_phone',
        'emergency_contact_relationship', 'status', 'verification_date',
        'verified_by', 'deactivation_reason',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'verification_date' => 'datetime',
            'monthly_income' => 'decimal:2',
            'household_size' => 'integer',
            'dependents_count' => 'integer',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function documents()
    {
        return $this->hasMany(BeneficiaryDocument::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function caseManagements()
    {
        return $this->hasMany(CaseManagement::class);
    }

    public function grievances()
    {
        return $this->hasMany(Grievance::class);
    }
}
