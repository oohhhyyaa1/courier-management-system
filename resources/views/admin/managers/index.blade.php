<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Branch managers</h2></x-slot>
    <div class="max-w-7xl mx-auto py-8 px-4">
        @if (session('success')) <div class="mb-4 text-green-700">{{ session('success') }}</div> @endif
        <a href="{{ route('admin.managers.create') }}" class="inline-block mb-4 px-4 py-2 bg-blue-600 text-white rounded">Add manager</a>
        <div class="bg-white shadow rounded overflow-x-auto"><table class="min-w-full text-sm"><thead><tr class="text-left border-b"><th class="p-3">Name</th><th class="p-3">Email</th><th class="p-3">Branch</th><th class="p-3">Actions</th></tr></thead><tbody>
        @forelse($managers as $manager)
            <tr class="border-b"><td class="p-3">{{ $manager->name }}</td><td class="p-3">{{ $manager->email }}</td><td class="p-3">{{ $manager->branch?->name ?? 'Unassigned' }}</td><td class="p-3 flex gap-3"><a class="text-blue-600" href="{{ route('admin.managers.edit', $manager) }}">Edit</a><form method="POST" action="{{ route('admin.managers.destroy', $manager) }}" onsubmit="return confirm('Delete this manager?')">@csrf @method('DELETE')<button class="text-red-600">Delete</button></form></td></tr>
        @empty <tr><td class="p-3" colspan="4">No managers yet.</td></tr> @endforelse
        </tbody></table></div><div class="mt-4">{{ $managers->links() }}</div>
    </div>
</x-app-layout>
