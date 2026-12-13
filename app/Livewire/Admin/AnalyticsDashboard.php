<?php

namespace App\Livewire\Admin;

use App\Models\Package;
use Carbon\CarbonPeriod;
use Carbon\CarbonPeriod;
use Livewire\Component;

class AnalyticsDashboard extends Component
{
    public array $dailyLabels = [];
    public array $dailyCounts = [];
    public array $statusLabels = [];
    public array $statusCounts = [];
    public array $branchLabels = [];
    public array $branchCounts = [];

    public function mount(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
        $this->loadMetrics();
    }

    public function refreshMetrics(): void
    {
        $this->loadMetrics();
        $this->dispatch('analytics-updated', dailyLabels: $this->dailyLabels, dailyCounts: $this->dailyCounts, statusLabels: $this->statusLabels, statusCounts: $this->statusCounts, branchLabels: $this->branchLabels, branchCounts: $this->branchCounts);
    }

    private function loadMetrics(): void
    {
        $start = now()->subDays(29)->startOfDay();
        $end = now()->endOfDay();

        $daily = Package::query()
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('DATE(created_at) as package_date, COUNT(*) as aggregate')
            ->groupBy('package_date')
            ->pluck('aggregate', 'package_date');

        $this->dailyLabels = [];
        $this->dailyCounts = [];
        foreach (CarbonPeriod::create($start->toDateString(), $end->toDateString()) as $date) {
            $key = $date->format('Y-m-d');
            $this->dailyLabels[] = $date->format('M j');
            $this->dailyCounts[] = (int) ($daily[$key] ?? 0);
        }

        $statuses = Package::query()->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')->pluck('aggregate', 'status');
        $statusOrder = ['pending', 'in_transit', 'out_for_delivery', 'delivered', 'returned'];
        $this->statusLabels = array_map(fn ($status) => ucwords(str_replace('_', ' ', $status)), $statusOrder);
        $this->statusCounts = array_map(fn ($status) => (int) ($statuses[$status] ?? 0), $statusOrder);

        $branches = \App\Models\Branch::query()
            ->withCount('originatingPackages')
            ->orderBy('name')
            ->get(['id', 'name']);
        $this->branchLabels = $branches->pluck('name')->all();
        $this->branchCounts = $branches->pluck('originating_packages_count')->map(fn ($count) => (int) $count)->all();
    }

    public function render()
    {
        return view('livewire.admin.analytics-dashboard');
    }
}
