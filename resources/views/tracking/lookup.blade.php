<x-guest-layout>
    <div class="min-h-screen bg-slate-50 flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-lg bg-white rounded-xl shadow-sm border p-8">
            <p class="text-sm font-semibold uppercase tracking-widest text-blue-600 text-center">Courier tracking</p>
            <h1 class="text-3xl font-bold text-slate-900 text-center mt-2">Track your package</h1>
            <p class="text-slate-600 text-center mt-3">Enter the tracking code printed on your receipt or package label.</p>
            <form method="GET" action="{{ route('track.form') }}" class="mt-8 space-y-4">
                <label for="code" class="block text-sm font-medium text-slate-700">Tracking code</label>
                <input id="code" name="code" value="{{ old('code', request('code')) }}" required maxlength="32" pattern="[A-Za-z0-9]{6,32}" class="w-full rounded-md border-slate-300" placeholder="e.g. 4F8K2M9Q7R1A">
                <button class="w-full rounded-md bg-blue-600 text-white py-3 font-semibold">Track package</button>
            </form>
        </div>
    </div>
</x-guest-layout>
