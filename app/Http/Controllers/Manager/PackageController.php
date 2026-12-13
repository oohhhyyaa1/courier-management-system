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
use SimpleSoftwareIO\QrCode\Facades\QrCode;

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
        $branches = Branch::where('id', '!=', auth()->user()->branch_id)->orderBy('name')->get();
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
        $qrCode = QrCode::format('svg')->size(240)->margin(1)->generate(route('track.package', $package->tracking_code));
        return view('manager.packages.show', compact('package', 'qrCode'));
    }

    public function edit(Package $package): View
    {
        $this->authorize('update', $package);
        $branches = Branch::where('id', '!=', auth()->user()->branch_id)->orderBy('name')->get();
        return view('manager.packages.form', compact('package', 'branches'));
    }

    public function label(Package $package): View
    {
        $this->authorize('view', $package);
        $qrCode = QrCode::format('svg')->size(320)->margin(1)->generate(route('track.package', $package->tracking_code));
        return view('manager.packages.label', compact('package', 'qrCode'));
    }

    public function downloadQr(Package $package)
    {
        $this->authorize('view', $package);
        $svg = QrCode::format('svg')->size(500)->margin(1)->generate(route('track.package', $package->tracking_code));
        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Content-Disposition' => 'attachment; filename="'.$package->tracking_code.'-qr.svg"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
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
