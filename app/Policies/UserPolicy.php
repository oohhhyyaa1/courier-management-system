<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool { return $user->isAdmin(); }
    public function create(User $user): bool { return $user->isAdmin(); }

    public function update(User $user, User $manager): bool
    {
        return $user->isAdmin() && $manager->isManager();
    }

    public function delete(User $user, User $manager): bool
    {
        return $user->isAdmin() && $manager->isManager();
    }
}
