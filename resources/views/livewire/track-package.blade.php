<div wire:poll.5s class="min-h-screen bg-slate-50 py-10 px-4">
    <div class="max-w-2xl mx-auto">
        <div class="text-center mb-8">
            <p class="text-sm font-semibold uppercase tracking-widest text-blue-600">Courier tracking</p>
            <h1 class="mt-2 text-3xl font-bold text-slate-900">Track your package</h1>
            <p class="mt-2 text-slate-600">Tracking code <span class="font-mono font-semibold">{{ $package->tracking_code }}</span></p>
            <p class="mt-2 text-xs text-slate-500">This page refreshes automatically every 5 seconds.</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border p-6 mb-6">
            <p class="text-sm text-slate-500">Current status</p>
            <p class="mt-1 text-2xl font-bold text-blue-700">{{ ucwords(str_replace('_', ' ', $package->status)) }}</p>
            <div class="grid grid-cols-2 gap-4 mt-6 text-sm">
                <div><p class="text-slate-500">From</p><p class="font-medium">{{ $package->originBranch->name }}</p></div>
                <div><p class="text-slate-500">To</p><p class="font-medium">{{ $package->destinationBranch->name }}</p></div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border p-6">
            <h2 class="font-semibold text-lg mb-5">Tracking timeline</h2>
            @if($timeline->isEmpty())
                <p class="text-slate-500">No tracking updates are available yet.</p>
            @else
                <ol class="space-y-5">
                    @foreach($timeline as $entry)
                        <li class="flex gap-4">
                            <span class="mt-1 h-3 w-3 rounded-full {{ $loop->last ? 'bg-blue-600' : 'bg-slate-300' }}"></span>
                            <div>
                                <p class="font-semibold text-slate-800">{{ ucwords(str_replace('_', ' ', $entry->status)) }}</p>
                                <p class="text-sm text-slate-500">{{ $entry->created_at->timezone(config('app.timezone'))->format('M j, Y g:i A') }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            @endif
            <p class="mt-6 text-xs text-slate-400">Last checked: {{ now()->format('g:i:s A') }}</p>
        </div>
    </div>
</div>
