<?php
namespace App\Policies;

use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Application $application): bool
    {
        if ($user->isAdmin()) return true;
        if ($user->isBeneficiary() && $user->beneficiary) {
            return $application->beneficiary_id === $user->beneficiary->id;
        }
        return false;
    }

    public function create(User $user): bool
    {
        return $user->isBeneficiary() && $user->beneficiary !== null;
    }

    public function update(User $user, Application $application): bool
    {
        if ($user->isAdmin()) return true;
        if ($user->isBeneficiary() && $user->beneficiary) {
            return $application->beneficiary_id === $user->beneficiary->id
                && in_array($application->status, ['draft']);
        }
        return false;
    }

    public function delete(User $user, Application $application): bool
    {
        if ($user->isBeneficiary() && $user->beneficiary) {
            return $application->beneficiary_id === $user->beneficiary->id
                && $application->status === 'draft';
        }
        return false;
    }
}
