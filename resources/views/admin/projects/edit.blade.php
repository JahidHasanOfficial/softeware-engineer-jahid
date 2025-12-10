@extends('admin.layout')
@section('title', 'Edit Project')

@section('content')
    <style>
        .page-top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;}
        .form-grid{display:grid;grid-template-columns:2fr 1fr;gap:16px;}
        .stack{display:grid;gap:12px;}
        .meta-card{background:rgba(255,255,255,0.02);border:1px solid var(--border);border-radius:12px;padding:14px;}
        .field{display:grid;gap:6px;}
        .muted{color:var(--muted);}
    </style>
    <div class="page-top">
        <div>
            <h2 style="margin:0;">Edit Project</h2>
            <div class="muted">{{ $project->title }}</div>
        </div>
        <a class="btn secondary" href="{{ route('admin.projects.index') }}">← Back</a>
    </div>

    @if(session('success'))
        <div class="alert" style="background:rgba(34,197,94,0.12);color:#bbf7d0;">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert">
            <strong>Whoops!</strong> Please fix the errors below.
        </div>
    @endif

    <form class="form-grid" method="POST" action="{{ route('admin.projects.update', $project) }}">
        @csrf
        @method('PUT')

        <div class="stack">
            <div class="card">
                <div class="field">
                    <label>Title *</label>
                    <input name="title" value="{{ old('title', $project->title) }}" required>
                    @error('title')<div class="alert">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label>Slug (optional)</label>
                    <input name="slug" value="{{ old('slug', $project->slug) }}" placeholder="auto-generated if empty">
                    @error('slug')<div class="alert">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label>Short Description</label>
                    <textarea name="short_description">{{ old('short_description', $project->short_description) }}</textarea>
                    @error('short_description')<div class="alert">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label>Description</label>
                    <textarea name="description" style="min-height:220px;">{{ old('description', $project->description) }}</textarea>
                    @error('description')<div class="alert">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <div class="stack">
            <div class="meta-card">
                <div class="field">
                    <label>Client</label>
                    <select name="client_id">
                        <option value="">-- None --</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ old('client_id', $project->client_id) == $client->id ? 'selected' : '' }}>{{ $client->company }}</option>
                        @endforeach
                    </select>
                    @error('client_id')<div class="alert">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label>Status *</label>
                    <select name="status" required>
                        @foreach(['draft','in_progress','completed','archived'] as $status)
                            <option value="{{ $status }}" {{ old('status', $project->status) === $status ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$status)) }}</option>
                        @endforeach
                    </select>
                    @error('status')<div class="alert">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label>Project URL</label>
                    <input name="project_url" value="{{ old('project_url', $project->project_url) }}">
                    @error('project_url')<div class="alert">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label>Repo URL</label>
                    <input name="repo_url" value="{{ old('repo_url', $project->repo_url) }}">
                    @error('repo_url')<div class="alert">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label>Start Date</label>
                    <input type="date" name="start_date" value="{{ old('start_date', optional($project->start_date)->format('Y-m-d')) }}">
                    @error('start_date')<div class="alert">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label>End Date</label>
                    <input type="date" name="end_date" value="{{ old('end_date', optional($project->end_date)->format('Y-m-d')) }}">
                    @error('end_date')<div class="alert">{{ $message }}</div>@enderror
                </div>
                <div class="field">
                    <label>Budget</label>
                    <input type="number" step="0.01" name="budget" value="{{ old('budget', $project->budget) }}">
                    @error('budget')<div class="alert">{{ $message }}</div>@enderror
                </div>
                <div class="checkbox">
                    <input type="checkbox" name="is_published" value="1" {{ old('is_published', $project->is_published) ? 'checked' : '' }}>
                    <label style="margin:0;">Published</label>
                </div>
            </div>

            <div style="display:flex; gap:10px;">
                <button class="btn" type="submit">Save</button>
                <a class="btn secondary" href="{{ route('admin.projects.index') }}">Cancel</a>
            </div>
        </div>
    </form>
@endsection

