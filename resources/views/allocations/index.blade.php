@extends('layouts.app')

@section('title', 'Material Allocations')

@section('content')
<h1 class="text-2xl font-bold mb-6">Material Allocations</h1>

<div class="bg-white rounded-xl shadow overflow-x-auto">
    <table class="w-full text-sm min-w-[800px]">
        <thead class="bg-slate-50 text-left">
            <tr>
                <th class="px-4 py-3">BOM Ref</th>
                <th class="px-4 py-3">Item Code</th>
                <th class="px-4 py-3">Description</th>
                <th class="px-4 py-3">Qty Allocated</th>
                <th class="px-4 py-3">Allocated To</th>
                <th class="px-4 py-3">Allocated By</th>
                <th class="px-4 py-3">Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($allocations as $row)
            <tr class="border-t">
                <td class="px-4 py-3">{{ $row->bom_reference_number }}</td>
                <td class="px-4 py-3 font-mono text-xs">{{ $row->item_code }}</td>
                <td class="px-4 py-3">{{ $row->description }}</td>
                <td class="px-4 py-3">{{ $row->allocated_quantity }}</td>
                <td class="px-4 py-3">{{ $row->allocated_to }}</td>
                <td class="px-4 py-3">{{ $row->allocated_by }}</td>
                <td class="px-4 py-3">{{ $row->allocated_at->format('d M Y H:i') }}</td>
            </tr>
            @empty
            <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">No allocations yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3">{{ $allocations->links() }}</div>
</div>
@endsection
