<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Package;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CourierDemoSeeder extends Seeder
{
    public function run(): void
    {
        $branches = collect([
            ['name' => 'Karachi Central', 'code' => 'KHI-CEN', 'address' => 'Karachi'],
            ['name' => 'Lahore Main', 'code' => 'LHE-MAIN', 'address' => 'Lahore'],
            ['name' => 'Islamabad Hub', 'code' => 'ISB-HUB', 'address' => 'Islamabad'],
        ])->mapWithKeys(function (array $data) {
            $branch = Branch::updateOrCreate(['code' => $data['code']], $data);
            return [$data['code'] => $branch];
        });

        $admin = User::firstOrNew(['email' => 'admin@courier.test']);
        $admin->name = 'Demo Administrator';
        $admin->password = Hash::make('ChangeMe123!');
        $admin->role = 'admin';
        $admin->branch_id = null;
        $admin->save();

        $managers = [];
        foreach ($branches as $code => $branch) {
            $manager = User::firstOrNew(['email' => strtolower($code).'@courier.test']);
            $manager->name = $branch->name.' Manager';
            $manager->password = Hash::make('ChangeMe123!');
            $manager->role = 'manager';
            $manager->branch_id = $branch->id;
            $manager->save();
            $managers[$branch->id] = $manager;
        }

        $statuses = ['pending', 'in_transit', 'out_for_delivery', 'delivered', 'returned'];
        $branchList = $branches->values();

        for ($i = 1; $i <= 30; $i++) {
            $origin = $branchList[($i - 1) % $branchList->count()];
            $destination = $branchList[$i % $branchList->count()];
            $status = $statuses[($i - 1) % count($statuses)];
            $createdAt = now()->subDays(random_int(0, 29))->subHours(random_int(0, 23));

            $package = Package::create([
                'sender_name' => fake()->name(),
                'receiver_name' => fake()->name(),
                'origin_branch_id' => $origin->id,
                'destination_branch_id' => $destination->id,
                'status' => $status,
                'weight' => fake()->randomFloat(2, 0.5, 25),
                'notes' => fake()->optional()->sentence(),
            ]);
            $package->created_at = $createdAt;
            $package->updated_at = $createdAt;
            $package->save();

            $initialLog = $package->statusLogs()->create([
                'status' => 'pending',
                'note' => 'Package registered.',
            ]);
            $initialLog->changed_by = $managers[$origin->id]->id;
            $initialLog->created_at = $createdAt;
            $initialLog->save();

            if ($status !== 'pending') {
                $statusLog = $package->statusLogs()->create([
                    'status' => $status,
                    'note' => 'Demo status update.',
                ]);
                $statusLog->changed_by = $managers[$origin->id]->id;
                $statusLog->created_at = $createdAt->copy()->addHours(random_int(1, 48));
                $statusLog->save();
            }
        }
    }
}
