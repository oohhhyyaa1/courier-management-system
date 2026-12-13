<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">{{ $branch->exists ? 'Edit branch' : 'Create branch' }}</h2></x-slot>
    <div class="max-w-2xl mx-auto py-8 px-4"><form method="POST" action="{{ $branch->exists ? route('admin.branches.update', $branch) : route('admin.branches.store') }}" class="bg-white p-6 shadow rounded space-y-4">
        @csrf @if($branch->exists) @method('PUT') @endif
        @foreach(['name' => 'Branch name', 'code' => 'Branch code', 'address' => 'Address', 'phone' => 'Phone'] as $field => $label)
            <label class="block"><span class="text-sm font-medium">{{ $label }}</span><input name="{{ $field }}" value="{{ old($field, $branch->$field) }}" class="mt-1 block w-full rounded border-gray-300" @if(in_array($field, ['name','code'])) required @endif>@error($field)<span class="text-red-600 text-sm">{{ $message }}</span>@enderror</label>
        @endforeach
        <button class="px-4 py-2 bg-blue-600 text-white rounded">Save branch</button>
    </form></div>
</x-app-layout>
