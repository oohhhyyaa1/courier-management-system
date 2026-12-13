<?php

use App\Models\Branch;
use App\Models\Package;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

function makeRoleUser(string $role, ?int $branchId = null): User
{
    $user = new User();
    $user->name = ucfirst($role).' User';
    $user->email = $role.'-'.uniqid().'@example.test';
    $user->password = Hash::make('StrongPassword123!');
    $user->role = $role;
    $user->branch_id = $branchId;
    $user->save();

    return $user;
}

function makeBranch(string $name): Branch
{
    return Branch::create([
        'name' => $name,
        'code' => strtoupper(substr(md5($name.uniqid()), 0, 8)),
    ]);
}

it('requires authentication for admin and manager route groups', function () {
    $this->get(route('admin.branches.index'))->assertRedirect(route('login'));
    $this->get(route('manager.packages.index'))->assertRedirect(route('login'));
});

it('allows admins to access branch and manager management', function () {
    $admin = makeRoleUser('admin');

    $this->actingAs($admin)->get(route('admin.branches.index'))->assertOk();
    $this->actingAs($admin)->get(route('admin.managers.index'))->assertOk();
});

it('denies managers and customers access to admin routes', function () {
    $branch = makeBranch('Central');
    $manager = makeRoleUser('manager', $branch->id);
    $customer = makeRoleUser('customer');

    $this->actingAs($manager)->get(route('admin.branches.index'))->assertForbidden();
    $this->actingAs($customer)->get(route('admin.managers.index'))->assertForbidden();
});

it('allows only managers to access manager package routes', function () {
    $branch = makeBranch('North');
    $manager = makeRoleUser('manager', $branch->id);
    $customer = makeRoleUser('customer');

    $this->actingAs($manager)->get(route('manager.packages.index'))->assertOk();
    $this->actingAs($customer)->get(route('manager.packages.index'))->assertForbidden();
});

it('prevents a manager from viewing a package from another branch', function () {
    $north = makeBranch('North branch');
    $south = makeBranch('South branch');
    $manager = makeRoleUser('manager', $north->id);

    $package = Package::create([
        'sender_name' => 'Sender',
        'receiver_name' => 'Receiver',
        'origin_branch_id' => $south->id,
        'destination_branch_id' => $north->id,
        'status' => 'pending',
        'weight' => 2.5,
    ]);

    $this->actingAs($manager)
        ->get(route('manager.packages.show', $package))
        ->assertForbidden();
});

it('keeps public tracking accessible without authentication', function () {
    $origin = makeBranch('Origin');
    $destination = makeBranch('Destination');
    $package = Package::create([
        'sender_name' => 'Sender',
        'receiver_name' => 'Receiver',
        'origin_branch_id' => $origin->id,
        'destination_branch_id' => $destination->id,
        'status' => 'pending',
        'weight' => 1.25,
    ]);

    $this->get(route('track.package', $package->tracking_code))->assertOk();
});

it('ignores a submitted role when redirecting after login', function () {
    $branch = makeBranch('Login branch');
    $manager = makeRoleUser('manager', $branch->id);

    $this->post(route('custom.login'), [
        'email' => $manager->email,
        'password' => 'StrongPassword123!',
        'role' => 'admin',
    ])->assertRedirect(route('manager.packages.index'));
});

it('does not mass assign privilege fields on users', function () {
    $branch = makeBranch('Protected branch');

    $user = User::create([
        'name' => 'Untrusted User',
        'email' => 'untrusted@example.test',
        'password' => Hash::make('StrongPassword123!'),
        'role' => 'admin',
        'branch_id' => $branch->id,
    ]);

    expect($user->fresh()->role)->toBe('customer')
        ->and($user->fresh()->branch_id)->toBeNull();
});
