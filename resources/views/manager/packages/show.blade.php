<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Package {{ $package->tracking_code }}</h2></x-slot>
    <div class="max-w-4xl mx-auto py-8 px-4 space-y-6">
        @if(session('success'))<p class="text-green-700">{{ session('success') }}</p>@endif
        <div class="bg-white p-6 shadow rounded grid md:grid-cols-2 gap-4">
            <p><strong>Sender:</strong> {{ $package->sender_name }}</p><p><strong>Receiver:</strong> {{ $package->receiver_name }}</p>
            <p><strong>Origin:</strong> {{ $package->originBranch->name }}</p><p><strong>Destination:</strong> {{ $package->destinationBranch->name }}</p>
            <p><strong>Status:</strong> {{ str_replace('_', ' ', ucfirst($package->status)) }}</p><p><strong>Weight:</strong> {{ $package->weight }} kg</p>
            <p class="md:col-span-2"><strong>Notes:</strong> {{ $package->notes ?: 'None' }}</p>
        </div>
        <div class="bg-white p-6 shadow rounded flex flex-col sm:flex-row items-center gap-6">
            <div class="shrink-0">{!! $qrCode !!}</div>
            <div class="space-y-2 text-center sm:text-left">
                <h3 class="font-semibold">Package QR code</h3>
                <p class="text-sm text-gray-600">Scan this code to open the public tracking page.</p>
                <div class="flex flex-wrap gap-3 justify-center sm:justify-start">
                    <a class="text-blue-600" href="{{ route('manager.packages.qr', $package) }}">Download QR (SVG)</a>
                    <a class="text-blue-600" href="{{ route('manager.packages.label', $package) }}" target="_blank" rel="noopener">Open printable label</a>
                </div>
            </div>
        </div>
        <div class="flex gap-4">
            <a class="text-blue-600" href="{{ route('manager.packages.edit', $package) }}">Edit package</a>
            <form method="POST" action="{{ route('manager.packages.destroy', $package) }}" onsubmit="return confirm('Delete this package and its status history?')">
                @csrf @method('DELETE')
                <button class="text-red-600">Delete package</button>
            </form>
        </div>
        <div class="bg-white p-6 shadow rounded"><h3 class="font-semibold mb-4">Status history</h3><ol class="space-y-3">@foreach($package->statusLogs as $log)<li class="border-l-2 pl-4"><strong>{{ str_replace('_', ' ', ucfirst($log->status)) }}</strong><p>{{ $log->note }}</p><small class="text-gray-500">{{ $log->created_at->format('Y-m-d H:i') }} by {{ $log->changedBy?->name ?? 'System' }}</small></li>@endforeach</ol></div>
    </div>
</x-app-layout>
