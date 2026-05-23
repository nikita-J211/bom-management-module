@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1 class="text-2xl font-bold mb-6">Dashboard</h1>

<div class="grid md:grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-sky-500">
        <p class="text-sm text-slate-500">Total BOMs Uploaded</p>
        <p class="text-3xl font-bold mt-1">{{ $stats['total_boms'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-amber-500">
        <p class="text-sm text-slate-500">Intents Pending</p>
        <p class="text-3xl font-bold mt-1">{{ $stats['intents_pending'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-green-500">
        <p class="text-sm text-slate-500">Allocations Made</p>
        <p class="text-3xl font-bold mt-1">{{ $stats['allocations_made'] }}</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow">
    <div class="px-6 py-4 border-b font-semibold">Recent BOM Uploads</div>
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left">
            <tr>
                <th class="px-6 py-3">Reference</th>
                <th class="px-6 py-3">Project</th>
                <th class="px-6 py-3">Version</th>
                <th class="px-6 py-3">Status</th>
                <th class="px-6 py-3">Uploaded</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($recentBoms as $bom)
            <tr class="border-t hover:bg-slate-50">
                <td class="px-6 py-3"><a href="{{ route('bom.show', $bom) }}" class="text-sky-700 hover:underline">{{ $bom->reference_number }}</a></td>
                <td class="px-6 py-3">{{ $bom->project->name }}</td>
                <td class="px-6 py-3">v{{ $bom->version }}</td>
                <td class="px-6 py-3 capitalize">{{ $bom->processing_status->value }}</td>
                <td class="px-6 py-3">{{ $bom->uploaded_at->format('d M Y H:i') }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-6 py-8 text-center text-slate-500">No BOMs uploaded yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
