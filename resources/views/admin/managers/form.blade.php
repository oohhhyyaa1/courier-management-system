<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">{{ $manager->exists ? 'Edit manager' : 'Create manager' }}</h2></x-slot>
    <div class="max-w-2xl mx-auto py-8 px-4"><form method="POST" action="{{ $manager->exists ? route('admin.managers.update', $manager) : route('admin.managers.store') }}" class="bg-white p-6 shadow rounded space-y-4">
        @csrf @if($manager->exists) @method('PUT') @endif
        <label class="block">Name<input name="name" value="{{ old('name', $manager->name) }}" required class="mt-1 block w-full rounded border-gray-300">@error('name')<span class="text-red-600">{{ $message }}</span>@enderror</label>
        <label class="block">Email<input type="email" name="email" value="{{ old('email', $manager->email) }}" required class="mt-1 block w-full rounded border-gray-300">@error('email')<span class="text-red-600">{{ $message }}</span>@enderror</label>
        <label class="block">Branch<select name="branch_id" required class="mt-1 block w-full rounded border-gray-300"><option value="">Choose branch</option>@foreach($branches as $branch)<option value="{{ $branch->id }}" @selected(old('branch_id', $manager->branch_id) == $branch->id)>{{ $branch->name }}</option>@endforeach</select>@error('branch_id')<span class="text-red-600">{{ $message }}</span>@enderror</label>
        <label class="block">Password {{ $manager->exists ? '(leave blank to keep current)' : '' }}<input type="password" name="password" @required(!$manager->exists) class="mt-1 block w-full rounded border-gray-300">@error('password')<span class="text-red-600">{{ $message }}</span>@enderror</label>
        <label class="block">Confirm password<input type="password" name="password_confirmation" @required(!$manager->exists) class="mt-1 block w-full rounded border-gray-300"></label>
        <button class="px-4 py-2 bg-blue-600 text-white rounded">Save manager</button>
    </form></div>
</x-app-layout>
