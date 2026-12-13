<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Package label {{ $package->tracking_code }}</title>
    @vite(['resources/css/app.css'])
    <style>@media print { .no-print { display: none !important; } body { background: white !important; } .label { box-shadow: none !important; border: 1px solid #ddd; } }</style>
</head>
<body class="bg-slate-100 p-6">
    <div class="no-print max-w-md mx-auto mb-4 flex justify-between">
        <a href="{{ route('manager.packages.show', $package) }}" class="text-blue-600">Back to package</a>
        <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded">Print label</button>
    </div>
    <main class="label bg-white max-w-md mx-auto p-8 rounded-xl shadow text-center">
        <p class="text-xs uppercase tracking-widest text-slate-500">Courier package</p>
        <h1 class="text-2xl font-bold mt-2">{{ $package->tracking_code }}</h1>
        <div class="my-5 flex justify-center">{!! $qrCode !!}</div>
        <p class="font-semibold">Scan to track this package</p>
        <div class="text-left border-t mt-6 pt-4 space-y-2 text-sm">
            <p><strong>Receiver:</strong> {{ $package->receiver_name }}</p>
            <p><strong>From:</strong> {{ $package->originBranch->name }}</p>
            <p><strong>To:</strong> {{ $package->destinationBranch->name }}</p>
            <p><strong>Weight:</strong> {{ $package->weight }} kg</p>
        </div>
    </main>
</body>
</html>
