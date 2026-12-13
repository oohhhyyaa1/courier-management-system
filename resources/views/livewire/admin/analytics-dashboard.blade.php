<div wire:poll.60s="refreshMetrics" class="space-y-6">
    @assets
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    @endassets

    <div class="grid md:grid-cols-3 gap-6">
        <section class="bg-white rounded-xl shadow p-5 md:col-span-2">
            <h3 class="font-semibold mb-4">Packages created per day (last 30 days)</h3>
            <canvas id="packages-daily-chart" height="120"></canvas>
        </section>
        <section class="bg-white rounded-xl shadow p-5">
            <h3 class="font-semibold mb-4">Status breakdown</h3>
            <canvas id="packages-status-chart"></canvas>
        </section>
        <section class="bg-white rounded-xl shadow p-5 md:col-span-3">
            <h3 class="font-semibold mb-4">Packages per branch</h3>
            <canvas id="packages-branch-chart" height="100"></canvas>
        </section>
    </div>

    @script
        <script>
            const dailyConfig = {
                type: 'line',
                data: {
                    labels: @json($dailyLabels),
                    datasets: [{ label: 'Packages', data: @json($dailyCounts), tension: 0.3, fill: false }]
                },
                options: { responsive: true, maintainAspectRatio: true, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
            };
            const statusConfig = {
                type: 'doughnut',
                data: {
                    labels: @json($statusLabels),
                    datasets: [{ data: @json($statusCounts) }]
                },
                options: { responsive: true }
            };
            const branchConfig = {
                type: 'bar',
                data: {
                    labels: @json($branchLabels),
                    datasets: [{ label: 'Packages', data: @json($branchCounts) }]
                },
                options: { responsive: true, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
            };

            const charts = [
                new Chart(document.getElementById('packages-daily-chart'), dailyConfig),
                new Chart(document.getElementById('packages-status-chart'), statusConfig),
                new Chart(document.getElementById('packages-branch-chart'), branchConfig)
            ];

            $wire.on('analytics-updated', (event) => {
                charts[0].data.labels = event.dailyLabels;
                charts[0].data.datasets[0].data = event.dailyCounts;
                charts[1].data.labels = event.statusLabels;
                charts[1].data.datasets[0].data = event.statusCounts;
                charts[2].data.labels = event.branchLabels;
                charts[2].data.datasets[0].data = event.branchCounts;
                charts.forEach((chart) => chart.update());
            });
        </script>
    @endscript
</div>
