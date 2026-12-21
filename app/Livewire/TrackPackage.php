<?php

namespace App\Livewire;

use App\Models\Package;
use Livewire\Component;

class TrackPackage extends Component
{
    public string $code;

    public function mount(string $code): void
    {
        $this->code = strtoupper($code);
        abort_unless(Package::where('tracking_code', $this->code)->exists(), 404);
    }

    public function render()
    {
        $package = Package::query()
            ->with(['originBranch:id,name', 'destinationBranch:id,name'])
            ->where('tracking_code', $this->code)
            ->firstOrFail();

        $timeline = $package->statusLogs()
            ->select(['id', 'package_id', 'status', 'created_at'])
            ->reorder()->oldest()
            ->get();

        return view('livewire.track-package', compact('package', 'timeline'));
    }
}
