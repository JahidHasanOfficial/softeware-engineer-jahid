@extends('admin.layout')
@section('title', 'Tags')
@section('page-title', 'Tags')
@section('page-description', 'Manage blog post tags')
@section('page-actions')
    <a href="{{ route('admin.tags.create') }}" class="btn btn-primary">
        <i class="mdi mdi-plus"></i> Add New Tag
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">All Tags</h4>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Name</th>
                                <th scope="col">Slug</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tags as $tag)
                                <tr>
                                    <td>
                                        <h5 class="font-size-16 mb-0">{{ $tag->name }}</h5>
                                    </td>
                                    <td><code>{{ $tag->slug }}</code></td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('admin.tags.edit', $tag) }}" class="btn btn-primary btn-sm">
                                                <i class="mdi mdi-pencil"></i> Edit
                                            </a>
                                            <form method="POST" action="{{ route('admin.tags.destroy', $tag) }}" 
                                                  onsubmit="return confirm('Are you sure you want to delete this tag?');">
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
                                    <td colspan="3" class="text-center py-4">
                                        <p class="text-muted mb-0">No tags found. <a href="{{ route('admin.tags.create') }}">Create one now</a></p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($tags->hasPages())
                    <div class="row mt-3">
                        <div class="col-12">
                            {{ $tags->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

