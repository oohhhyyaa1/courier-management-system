<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">{{ $package->exists ? 'Update package' : 'Create package' }}</h2></x-slot>
    <div class="max-w-2xl mx-auto py-8 px-4"><form method="POST" action="{{ $package->exists ? route('manager.packages.update', $package) : route('manager.packages.store') }}" class="bg-white p-6 shadow rounded space-y-4">
        @csrf @if($package->exists) @method('PUT') @endif
        <label class="block">Sender name<input name="sender_name" value="{{ old('sender_name', $package->sender_name) }}" required class="mt-1 block w-full rounded border-gray-300">@error('sender_name')<span class="text-red-600">{{ $message }}</span>@enderror</label>
        <label class="block">Receiver name<input name="receiver_name" value="{{ old('receiver_name', $package->receiver_name) }}" required class="mt-1 block w-full rounded border-gray-300">@error('receiver_name')<span class="text-red-600">{{ $message }}</span>@enderror</label>
        <label class="block">Destination branch<select name="destination_branch_id" required class="mt-1 block w-full rounded border-gray-300"><option value="">Choose branch</option>@foreach($branches as $branch)<option value="{{ $branch->id }}" @selected(old('destination_branch_id', $package->destination_branch_id) == $branch->id)>{{ $branch->name }}</option>@endforeach</select>@error('destination_branch_id')<span class="text-red-600">{{ $message }}</span>@enderror</label>
        <label class="block">Weight (kg)<input type="number" min="0.01" step="0.01" name="weight" value="{{ old('weight', $package->weight) }}" required class="mt-1 block w-full rounded border-gray-300">@error('weight')<span class="text-red-600">{{ $message }}</span>@enderror</label>
        @if($package->exists)
            <label class="block">Status<select name="status" required class="mt-1 block w-full rounded border-gray-300">@foreach(['pending','in_transit','out_for_delivery','delivered','returned'] as $status)<option value="{{ $status }}" @selected(old('status', $package->status) === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>@endforeach</select></label>
            <label class="block">Status update note<textarea name="status_note" class="mt-1 block w-full rounded border-gray-300">{{ old('status_note') }}</textarea></label>
        @endif
        <label class="block">Notes<textarea name="notes" class="mt-1 block w-full rounded border-gray-300">{{ old('notes', $package->notes) }}</textarea></label>
        <button class="px-4 py-2 bg-blue-600 text-white rounded">Save package</button>
    </form></div>
</x-app-layout>
