@extends('admin.layout')
@section('title', 'Projects')
@section('page-title', 'Projects')
@section('page-description', 'Manage your portfolio projects')
@section('page-actions')
    <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">
        <i class="mdi mdi-plus"></i> Add New Project
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h5 class="text-muted font-size-14 mb-2">Total Projects</h5>
                        <h3 class="mb-0">{{ $projects->total() }}</h3>
                    </div>
                    <div class="avatar-sm">
                        <span class="avatar-title bg-primary rounded-circle font-size-18">
                            <i class="mdi mdi-folder-multiple"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h5 class="text-muted font-size-14 mb-2">Published</h5>
                        <h3 class="mb-0">{{ $projects->where('is_published', true)->count() }}</h3>
                    </div>
                    <div class="avatar-sm">
                        <span class="avatar-title bg-success rounded-circle font-size-18">
                            <i class="mdi mdi-check-circle"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h5 class="text-muted font-size-14 mb-2">In Progress</h5>
                        <h3 class="mb-0">{{ $projects->where('status', 'in_progress')->count() }}</h3>
                    </div>
                    <div class="avatar-sm">
                        <span class="avatar-title bg-warning rounded-circle font-size-18">
                            <i class="mdi mdi-clock"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h5 class="text-muted font-size-14 mb-2">Completed</h5>
                        <h3 class="mb-0">{{ $projects->where('status', 'completed')->count() }}</h3>
                    </div>
                    <div class="avatar-sm">
                        <span class="avatar-title bg-info rounded-circle font-size-18">
                            <i class="mdi mdi-check-all"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">All Projects</h4>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Title</th>
                                <th scope="col">Status</th>
                                <th scope="col">Client</th>
                                <th scope="col">Published</th>
                                <th scope="col">Updated</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($projects as $project)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($project->featuredMedia)
                                                <img src="{{ Storage::url($project->featuredMedia->filepath) }}" 
                                                     alt="{{ $project->title }}"
                                                     class="me-2 rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                            @endif
                                            <div>
                                                <h5 class="font-size-16 mb-0">{{ $project->title }}</h5>
                                                <p class="text-muted mb-0">{{ Str::limit($project->short_description ?? '', 50) }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            $statusClass = [
                                                'draft' => 'secondary',
                                                'in_progress' => 'primary',
                                                'completed' => 'success',
                                                'archived' => 'danger'
                                            ];
                                            $status = $project->status ?? 'draft';
                                            $badgeClass = $statusClass[$status] ?? 'secondary';
                                        @endphp
                                        <span class="badge bg-{{ $badgeClass }}">
                                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                                        </span>
                                    </td>
                                    <td>{{ $project->client->company ?? '—' }}</td>
                                    <td>
                                        @if($project->is_published)
                                            <span class="badge bg-success">Yes</span>
                                        @else
                                            <span class="badge bg-secondary">No</span>
                                        @endif
                                    </td>
                                    <td>{{ optional($project->updated_at)->diffForHumans() }}</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-primary btn-sm">
                                                <i class="mdi mdi-pencil"></i> Edit
                                            </a>
                                            <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" 
                                                  onsubmit="return confirm('Are you sure you want to delete this project?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="mdi mdi-delete"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <p class="text-muted mb-0">No projects found. <a href="{{ route('admin.projects.create') }}">Create one now</a></p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($projects->hasPages())
                    <div class="row mt-3">
                        <div class="col-12">
                            {{ $projects->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
