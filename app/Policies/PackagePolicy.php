<?php

namespace App\Policies;

use App\Models\Package;
use App\Models\User;

class PackagePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || ($user->isManager() && $user->branch_id !== null);
    }
    public function view(User $user, Package $package): bool
    {
        return $user->isAdmin() || ($user->isManager() && $user->branch_id !== null
            && $user->branch_id === $package->origin_branch_id);
    }
    public function create(User $user): bool
    {
        return $user->isAdmin() || ($user->isManager() && $user->branch_id !== null);
    }
    public function update(User $user, Package $package): bool { return $this->view($user, $package); }
    public function delete(User $user, Package $package): bool { return $this->view($user, $package); }
}
