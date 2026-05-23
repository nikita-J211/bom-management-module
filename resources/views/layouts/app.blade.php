<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'BOM Management') — {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen">
    <nav class="bg-slate-900 text-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('dashboard') }}" class="font-semibold text-lg">BOM Portal</a>
            @auth
            <div class="flex flex-wrap gap-4 text-sm items-center">
                <a href="{{ route('dashboard') }}" class="hover:text-sky-300">Dashboard</a>
                <a href="{{ route('bom.index') }}" class="hover:text-sky-300">BOMs</a>
                @can('create', App\Models\BomHeader::class)
                <a href="{{ route('bom.create') }}" class="hover:text-sky-300">Upload BOM</a>
                @endcan
                @can('viewAny', App\Models\PurchaseIntent::class)
                <a href="{{ route('purchase-intents.index') }}" class="hover:text-sky-300">Purchase Intents</a>
                @endcan
                @can('viewAny', App\Models\MaterialAllocation::class)
                <a href="{{ route('allocations.index') }}" class="hover:text-sky-300">Allocations</a>
                @endcan
                <span class="text-slate-400">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-slate-300 hover:text-white">Logout</button>
                </form>
            </div>
            @endauth
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-8">
        @if (session('success'))
            <div class="mb-4 rounded-lg bg-green-100 border border-green-300 text-green-800 px-4 py-3">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-100 border border-red-300 text-red-800 px-4 py-3">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
    @stack('scripts')
</body>
</html>
