<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Branches</h2></x-slot>
    <div class="max-w-7xl mx-auto py-8 px-4">
        @if (session('success')) <div class="mb-4 text-green-700">{{ session('success') }}</div> @endif
        <a href="{{ route('admin.branches.create') }}" class="inline-block mb-4 px-4 py-2 bg-blue-600 text-white rounded">Add branch</a>
        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="min-w-full text-sm"><thead><tr class="text-left border-b"><th class="p-3">Name</th><th class="p-3">Code</th><th class="p-3">Origin packages</th><th class="p-3">Destination packages</th><th class="p-3">Actions</th></tr></thead><tbody>
            @forelse ($branches as $branch)
                <tr class="border-b"><td class="p-3">{{ $branch->name }}</td><td class="p-3">{{ $branch->code }}</td><td class="p-3">{{ $branch->originating_packages_count }}</td><td class="p-3">{{ $branch->destination_packages_count }}</td><td class="p-3 flex gap-3"><a class="text-blue-600" href="{{ route('admin.branches.edit', $branch) }}">Edit</a><form method="POST" action="{{ route('admin.branches.destroy', $branch) }}" onsubmit="return confirm('Delete this branch?')">@csrf @method('DELETE')<button class="text-red-600">Delete</button></form></td></tr>
            @empty <tr><td class="p-3" colspan="5">No branches yet.</td></tr> @endforelse
            </tbody></table>
        </div>
        <div class="mt-4">{{ $branches->links() }}</div>
    </div>
</x-app-layout>
