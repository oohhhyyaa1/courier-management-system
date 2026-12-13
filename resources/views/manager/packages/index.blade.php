<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Branch packages</h2></x-slot>
    <div class="max-w-7xl mx-auto py-8 px-4">
        @if(session('success'))<p class="mb-4 text-green-700">{{ session('success') }}</p>@endif
        <a href="{{ route('manager.packages.create') }}" class="inline-block mb-4 px-4 py-2 bg-blue-600 text-white rounded">Create package</a>
        <div class="bg-white shadow rounded overflow-x-auto"><table class="min-w-full text-sm"><thead><tr class="text-left border-b"><th class="p-3">Tracking code</th><th class="p-3">Receiver</th><th class="p-3">Destination</th><th class="p-3">Status</th><th class="p-3">Created</th><th class="p-3">Action</th></tr></thead><tbody>
        @forelse($packages as $package)
            <tr class="border-b"><td class="p-3 font-mono">{{ $package->tracking_code }}</td><td class="p-3">{{ $package->receiver_name }}</td><td class="p-3">{{ $package->destinationBranch->name }}</td><td class="p-3">{{ str_replace('_', ' ', ucfirst($package->status)) }}</td><td class="p-3">{{ $package->created_at->format('Y-m-d') }}</td><td class="p-3"><a class="text-blue-600" href="{{ route('manager.packages.show', $package) }}">View</a></td></tr>
        @empty<tr><td colspan="6" class="p-3">No packages for this branch yet.</td></tr>@endforelse
        </tbody></table></div><div class="mt-4">{{ $packages->links() }}</div>
    </div>
</x-app-layout>
