@extends('layouts.app')

@section('title', $bom->reference_number)

@section('content')
<div class="flex flex-wrap justify-between items-start gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold">{{ $bom->reference_number }}</h1>
        <p class="text-slate-600 text-sm mt-1">{{ $bom->project->name }} · Version {{ $bom->version }} · {{ $bom->original_filename }}</p>
    </div>
    <div class="flex gap-2 items-center">
        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-slate-200 text-slate-800">
            🔒 Read-only
        </span>
        <span id="processing-badge" class="inline-flex px-3 py-1 rounded-full text-xs font-semibold capitalize
            @if($bom->processing_status->value === 'completed') bg-green-100 text-green-800
            @elseif($bom->processing_status->value === 'failed') bg-red-100 text-red-800
            @else bg-amber-100 text-amber-800 @endif">
            {{ $bom->processing_status->value }}
        </span>
    </div>
</div>

<div id="progress-panel" class="mb-6 @if($bom->processing_status->value === 'completed') hidden @endif">
    <div class="bg-white rounded-xl shadow p-4">
        <div class="flex justify-between text-sm mb-2">
            <span>Inventory check progress</span>
            <span id="progress-text">{{ $bom->processed_lines }} / {{ $bom->total_lines }} lines</span>
        </div>
        <div class="w-full bg-slate-200 rounded-full h-2">
            <div id="progress-bar" class="bg-sky-600 h-2 rounded-full transition-all" style="width: {{ $bom->progressPercent() }}%"></div>
        </div>
    </div>
</div>

@if ($bom->intentBatch)
<p class="text-sm text-slate-600 mb-4">Purchase intent batch: <strong>{{ $bom->intentBatch->batch_number }}</strong> ({{ $bom->intentBatch->intent_count }} intents)</p>
@endif

<div class="bg-white rounded-xl shadow overflow-x-auto">
    <table class="w-full text-sm min-w-[900px]">
        <thead class="bg-slate-50 text-left">
            <tr>
                <th class="px-3 py-3">#</th>
                <th class="px-3 py-3">Item Code</th>
                <th class="px-3 py-3">Description</th>
                <th class="px-3 py-3">UOM</th>
                <th class="px-3 py-3">Req. Qty</th>
                <th class="px-3 py-3">Specification</th>
                <th class="px-3 py-3">Allocated To</th>
                <th class="px-3 py-3">Stock Status</th>
                <th class="px-3 py-3">Avail.</th>
            </tr>
        </thead>
        <tbody id="line-items-body">
            @foreach ($lineItems as $line)
            <tr class="border-t" data-line-id="{{ $line->id }}">
                <td class="px-3 py-2">{{ $line->line_number }}</td>
                <td class="px-3 py-2 font-mono text-xs">{{ $line->displayItemCode() }}</td>
                <td class="px-3 py-2">{{ $line->description }}</td>
                <td class="px-3 py-2">{{ $line->uom }}</td>
                <td class="px-3 py-2">{{ $line->required_quantity }}</td>
                <td class="px-3 py-2 max-w-xs truncate" title="{{ $line->specification }}">{{ $line->specification }}</td>
                <td class="px-3 py-2">{{ $line->allocated_to }}</td>
                <td class="px-3 py-2 status-cell">
                    @php $status = $line->inventory_status; @endphp
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-medium {{ $status->badgeClass() }}">
                        {{ $status->icon() }} {{ $status->label() }}
                    </span>
                </td>
                <td class="px-3 py-2 avail-cell">{{ $line->available_quantity ?? '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="px-4 py-3">{{ $lineItems->links() }}</div>
</div>
@endsection

@push('scripts')
<script>
(function poll() {
    const statusUrl = @json(route('bom.status', $bom));
    const completed = @json($bom->processing_status->value === 'completed');

    if (completed) return;

    const interval = setInterval(async () => {
        try {
            const res = await fetch(statusUrl, { headers: { 'Accept': 'application/json' } });
            const data = await res.json();
            document.getElementById('progress-text').textContent =
                `${data.processed_lines} / ${data.total_lines} lines`;
            document.getElementById('progress-bar').style.width = `${data.progress_percent}%`;

            if (data.completed || data.processing_status === 'failed') {
                clearInterval(interval);
                if (data.completed) {
                    window.location.reload();
                } else {
                    document.getElementById('processing-badge').textContent = 'failed';
                    document.getElementById('processing-badge').className =
                        'inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800';
                }
            }
        } catch (e) {
            console.error(e);
        }
    }, 2000);
})();
</script>
@endpush
