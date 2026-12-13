<?php

namespace App\Policies;

use App\Models\Branch;
use App\Models\User;

class BranchPolicy
{
    public function viewAny(User $user): bool { return $user->isAdmin(); }
    public function view(User $user, Branch $branch): bool
    {
        return $user->isAdmin() || ($user->isManager() && $user->branch_id === $branch->id);
    }
    public function create(User $user): bool { return $user->isAdmin(); }
    public function update(User $user, Branch $branch): bool { return $user->isAdmin(); }
    public function delete(User $user, Branch $branch): bool
    {
        return $user->isAdmin()
            && !$branch->managers()->exists()
            && !$branch->originatingPackages()->exists()
            && !$branch->destinationPackages()->exists();
    }
}
