@extends('layouts.app')

@section('title', 'BOM List')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Bill of Materials</h1>
    @can('create', App\Models\BomHeader::class)
    <a href="{{ route('bom.create') }}" class="bg-sky-700 text-white px-4 py-2 rounded-lg text-sm">Upload BOM</a>
    @endcan
</div>

<form method="GET" class="mb-4 flex gap-2">
    <select name="project_id" class="border rounded-lg px-3 py-2 text-sm" onchange="this.form.submit()">
        <option value="">All Projects</option>
        @foreach ($projects as $project)
            <option value="{{ $project->id }}" @selected(request('project_id') == $project->id)>{{ $project->name }}</option>
        @endforeach
    </select>
</form>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left">
            <tr>
                <th class="px-4 py-3">Reference</th>
                <th class="px-4 py-3">Project</th>
                <th class="px-4 py-3">Ver.</th>
                <th class="px-4 py-3">Lines</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Uploaded</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($boms as $bom)
            <tr class="border-t hover:bg-slate-50">
                <td class="px-4 py-3"><a href="{{ route('bom.show', $bom) }}" class="text-sky-700 font-medium">{{ $bom->reference_number }}</a></td>
                <td class="px-4 py-3">{{ $bom->project->name }}</td>
                <td class="px-4 py-3">v{{ $bom->version }}</td>
                <td class="px-4 py-3">{{ $bom->total_lines }}</td>
                <td class="px-4 py-3 capitalize">{{ $bom->processing_status->value }}</td>
                <td class="px-4 py-3">{{ $bom->uploaded_at->format('d M Y H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="px-4 py-3">{{ $boms->links() }}</div>
</div>
@endsection
