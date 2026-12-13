<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePackageRequest;
use App\Http\Requests\UpdatePackageRequest;
use App\Models\Branch;
use App\Models\Package;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Package::class);
        $packages = Package::with(['originBranch', 'destinationBranch'])
            ->where('origin_branch_id', auth()->user()->branch_id)
            ->latest()->paginate(20);

        return view('manager.packages.index', compact('packages'));
    }

    public function create(): View
    {
        $this->authorize('create', Package::class);
        $branches = Branch::whereKeyNot(auth()->user()->branch_id)->orderBy('name')->get();
        return view('manager.packages.form', ['package' => new Package(), 'branches' => $branches]);
    }

    public function store(StorePackageRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $package = DB::transaction(function () use ($data) {
            $package = Package::create([
                'sender_name' => $data['sender_name'],
                'receiver_name' => $data['receiver_name'],
                'origin_branch_id' => auth()->user()->branch_id,
                'destination_branch_id' => $data['destination_branch_id'],
                'status' => 'pending',
                'weight' => $data['weight'],
                'notes' => $data['notes'] ?? null,
            ]);

            $log = $package->statusLogs()->create(['status' => 'pending', 'note' => 'Package created.']);
            $log->changed_by = auth()->id();
            $log->save();

            return $package;
        });

        return redirect()->route('manager.packages.show', $package)->with('success', 'Package created.');
    }

    public function show(Package $package): View
    {
        $this->authorize('view', $package);
        $package->load(['originBranch', 'destinationBranch', 'statusLogs.changedBy']);
        return view('manager.packages.show', compact('package'));
    }

    public function edit(Package $package): View
    {
        $this->authorize('update', $package);
        $branches = Branch::whereKeyNot(auth()->user()->branch_id)->orderBy('name')->get();
        return view('manager.packages.form', compact('package', 'branches'));
    }

    public function destroy(Package $package): RedirectResponse
    {
        $this->authorize('delete', $package);
        $package->delete();
        return redirect()->route('manager.packages.index')->with('success', 'Package deleted.');
    }

    public function update(UpdatePackageRequest $request, Package $package): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $package) {
            $previousStatus = $package->status;
            $package->update([
                'sender_name' => $data['sender_name'],
                'receiver_name' => $data['receiver_name'],
                'destination_branch_id' => $data['destination_branch_id'],
                'status' => $data['status'],
                'weight' => $data['weight'],
                'notes' => $data['notes'] ?? null,
            ]);

            if ($previousStatus !== $package->status) {
                $log = $package->statusLogs()->create([
                    'status' => $package->status,
                    'note' => $data['status_note'] ?? null,
                ]);
                $log->changed_by = auth()->id();
                $log->save();
            }
        });

        return redirect()->route('manager.packages.show', $package)->with('success', 'Package updated.');
    }
}
