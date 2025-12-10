@extends('admin.layout')
@section('title', 'Projects')

@section('content')
    <style>
        .page-top { display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; }
        .pill.draft{background:rgba(148,163,184,0.2);color:#cbd5e1;}
        .pill.in_progress{background:rgba(37,99,235,0.15);color:#93c5fd;}
        .pill.completed{background:rgba(34,197,94,0.15);color:#86efac;}
        .pill.archived{background:rgba(244,63,94,0.15);color:#fca5a5;}
        .quick-stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-top:16px;}
        .stat-card{padding:12px 14px;border:1px solid var(--border);border-radius:12px;background:rgba(255,255,255,0.02);}
        .stat-label{color:var(--muted);font-size:13px;margin-bottom:4px;}
        .stat-value{font-weight:700;font-size:20px;}
        .table-wrap table tr:hover td{background:rgba(255,255,255,0.02);}
        .actions{display:flex;gap:10px;justify-content:flex-end;}
        .danger-link{color:#fca5a5;}
    </style>

    <div class="page-top">
        <div>
            <h2 style="margin:0;">Projects</h2>
            <div class="muted">Manage portfolio projects</div>
        </div>
        <a class="btn" href="{{ route('admin.projects.create') }}">+ New Project</a>
    </div>

    <div class="quick-stats">
        <div class="stat-card">
            <div class="stat-label">Total</div>
            <div class="stat-value">{{ $projects->total() }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Published</div>
            <div class="stat-value">{{ $projects->where('is_published', true)->count() }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">In Progress</div>
            <div class="stat-value">{{ $projects->where('status', 'in_progress')->count() }}</div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <div class="card table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Client</th>
                    <th>Published</th>
                    <th>Updated</th>
                    <th style="width:140px;"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $project)
                    <tr>
                        <td>{{ $project->title }}</td>
                        <td><span class="pill {{ str_replace('-', '_', $project->status) }}">{{ ucfirst(str_replace('_',' ', $project->status)) }}</span></td>
                        <td>{{ $project->client->company ?? '—' }}</td>
                        <td>{{ $project->is_published ? 'Yes' : 'No' }}</td>
                        <td>{{ optional($project->updated_at)->diffForHumans() }}</td>
                        <td class="actions">
                            <a class="link" href="{{ route('admin.projects.edit', $project) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" onsubmit="return confirm('Delete this project?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="link danger-link" style="background:none;border:none;cursor:pointer;">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="muted">No projects found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="muted" style="margin-top:8px;">
        {{ $projects->links() }}
    </div>
@endsection

