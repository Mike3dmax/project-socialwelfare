<?php
namespace App\Policies;

use App\Models\AssistanceDistribution;
use App\Models\User;

class DistributionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, AssistanceDistribution $distribution): bool
    {
        if ($user->isAdmin()) return true;
        return $user->isBeneficiary() && $user->beneficiary
            && $distribution->application->beneficiary_id === $user->beneficiary->id;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }
}
