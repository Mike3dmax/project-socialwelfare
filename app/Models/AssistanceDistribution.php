<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AssistanceDistribution extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id', 'release_date', 'amount', 'distribution_method',
        'reference_number', 'released_by', 'beneficiary_signature_path',
        'photo_proof_path', 'receipt_number', 'items_distributed', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'release_date' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function releasedBy()
    {
        return $this->belongsTo(User::class, 'released_by');
    }
}
