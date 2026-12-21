<?php

namespace App\Providers;

use App\Models\Branch;
use App\Models\Package;
use App\Models\User;
use App\Policies\BranchPolicy;
use App\Policies\PackagePolicy;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Branch::class => BranchPolicy::class,
        Package::class => PackagePolicy::class,
        User::class => UserPolicy::class,
    ];

    public function boot(): void
    {
        //
    }
}
