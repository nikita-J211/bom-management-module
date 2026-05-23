@extends('layouts.app')

@section('title', 'Purchase Intents')

@section('content')
<h1 class="text-2xl font-bold mb-6">Purchase Intents</h1>

<div class="bg-white rounded-xl shadow overflow-x-auto">
    <table class="w-full text-sm min-w-[960px]">
        <thead class="bg-slate-50 text-left">
            <tr>
                <th class="px-4 py-3">BOM Ref</th>
                <th class="px-4 py-3">Batch</th>
                <th class="px-4 py-3">Item</th>
                <th class="px-4 py-3">Required</th>
                <th class="px-4 py-3">Available</th>
                <th class="px-4 py-3">Shortfall</th>
                <th class="px-4 py-3">Priority</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Raised</th>
                @can('updateAny', App\Models\PurchaseIntent::class)
                <th class="px-4 py-3">Action</th>
                @endcan
            </tr>
        </thead>
        <tbody>
            @foreach ($intents as $intent)
            <tr class="border-t">
                <td class="px-4 py-3">{{ $intent->bom_reference_number }}</td>
                <td class="px-4 py-3 font-mono text-xs">{{ $intent->batch?->batch_number }}</td>
                <td class="px-4 py-3">
                    <div class="font-mono text-xs">{{ $intent->item_code }}</div>
                    <div class="text-slate-600">{{ Str::limit($intent->description, 40) }}</div>
                </td>
                <td class="px-4 py-3">{{ $intent->required_quantity }}</td>
                <td class="px-4 py-3">{{ $intent->available_quantity }}</td>
                <td class="px-4 py-3 font-semibold text-red-700">{{ $intent->shortfall_quantity }}</td>
                <td class="px-4 py-3 capitalize">{{ $intent->priority }}</td>
                <td class="px-4 py-3 capitalize">{{ $intent->status->value }}</td>
                <td class="px-4 py-3">{{ $intent->raised_at->format('d M Y') }}</td>
                @can('update', $intent)
                <td class="px-4 py-3">
                    <form method="POST" action="{{ route('purchase-intents.update-status', $intent) }}" class="flex gap-1">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="border rounded text-xs px-1 py-1" onchange="this.form.submit()">
                            @foreach (['pending', 'acknowledged', 'po_raised'] as $s)
                                <option value="{{ $s }}" @selected($intent->status->value === $s)>{{ str_replace('_', ' ', $s) }}</option>
                            @endforeach
                        </select>
                    </form>
                </td>
                @endcan
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="px-4 py-3">{{ $intents->links() }}</div>
</div>
@endsection
