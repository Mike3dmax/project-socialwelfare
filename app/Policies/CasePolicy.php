<?php
namespace App\Policies;

use App\Models\CaseManagement;
use App\Models\User;

class CasePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, CaseManagement $case): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, CaseManagement $case): bool
    {
        return $user->isAdmin();
    }
}
