@extends('admin.layout')
@section('title', 'Posts')
@section('page-title', 'Posts')
@section('page-description', 'Manage blog posts')
@section('page-actions')
    <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">
        <i class="mdi mdi-plus"></i> Add New Post
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">All Posts</h4>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Title</th>
                                <th scope="col">Author</th>
                                <th scope="col">Status</th>
                                <th scope="col">Views</th>
                                <th scope="col">Published</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($posts as $post)
                                <tr>
                                    <td>
                                        <h5 class="font-size-16 mb-0">{{ $post->title }}</h5>
                                        <p class="text-muted mb-0">{{ Str::limit($post->excerpt ?? '', 50) }}</p>
                                    </td>
                                    <td>{{ $post->user->name ?? 'N/A' }}</td>
                                    <td>
                                        @if($post->status === 'published')
                                            <span class="badge bg-success">Published</span>
                                        @else
                                            <span class="badge bg-secondary">Draft</span>
                                        @endif
                                    </td>
                                    <td>{{ $post->views ?? 0 }}</td>
                                    <td>{{ optional($post->published_at)->format('M d, Y') ?? 'Not published' }}</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-primary btn-sm">
                                                <i class="mdi mdi-pencil"></i> Edit
                                            </a>
                                            <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" 
                                                  onsubmit="return confirm('Are you sure you want to delete this post?');">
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
                                        <p class="text-muted mb-0">No posts found. <a href="{{ route('admin.posts.create') }}">Create one now</a></p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($posts->hasPages())
                    <div class="row mt-3">
                        <div class="col-12">
                            {{ $posts->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

