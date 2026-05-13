<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'is_active', 'last_login_at'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    public function beneficiary()
    {
        return $this->hasOne(Beneficiary::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isBeneficiary(): bool
    {
        return $this->role === 'beneficiary';
    }

    public function notifications()
    {
        return $this->hasMany(\App\Models\Notification::class);
    }

    public function assignedCases()
    {
        return $this->hasMany(CaseManagement::class, 'assigned_social_worker_id');
    }
}
