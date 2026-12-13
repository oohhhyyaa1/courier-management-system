<?php

namespace App\Providers;

use App\Models\Branch;
use App\Models\Package;
use App\Policies\BranchPolicy;
use App\Policies\PackagePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Branch::class => BranchPolicy::class,
        Package::class => PackagePolicy::class,
    ];

    public function boot(): void
    {
        //
    }
}
