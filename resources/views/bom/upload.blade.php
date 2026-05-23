@extends('layouts.app')

@section('title', 'Upload BOM')

@section('content')
<h1 class="text-2xl font-bold mb-6">Upload BOM</h1>

<div class="bg-white rounded-xl shadow p-6 max-w-2xl">
    <p class="text-sm text-slate-600 mb-4">
        Accepts Excel (.xls, .xlsx) or CSV matching
        <a href="{{ asset('samples/BOM_Template.csv') }}" class="text-sky-700 underline">BOM_Template.csv</a>
        or reference formats BOM_REV_1 / BOM_REV_2.
    </p>

    <form method="POST" action="{{ route('bom.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Project</label>
            <select name="project_id" required class="w-full border rounded-lg px-3 py-2">
                @foreach ($projects as $project)
                    <option value="{{ $project->id }}" @selected(old('project_id') == $project->id)>{{ $project->name }} ({{ $project->code }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">BOM File</label>
            <input type="file" name="bom_file" accept=".xls,.xlsx,.csv" required class="w-full border rounded-lg px-3 py-2">
        </div>
        <button type="submit" class="bg-sky-700 text-white px-6 py-2 rounded-lg hover:bg-sky-800">Upload & Process</button>
    </form>
</div>
@endsection
