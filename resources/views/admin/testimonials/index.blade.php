@extends('admin.layout')
@section('title', 'Testimonials')
@section('page-title', 'Testimonials')
@section('page-description', 'Manage client testimonials')
@section('page-actions')
    <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary">
        <i class="mdi mdi-plus"></i> Add New Testimonial
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">All Testimonials</h4>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Client</th>
                                <th scope="col">Position</th>
                                <th scope="col">Company</th>
                                <th scope="col">Message</th>
                                <th scope="col">Featured</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($testimonials as $testimonial)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($testimonial->clientMedia)
                                                <img src="{{ Storage::url($testimonial->clientMedia->filepath) }}" 
                                                     alt="{{ $testimonial->client_name }}"
                                                     class="me-2 rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                                            @endif
                                            <div>
                                                <h5 class="font-size-16 mb-0">{{ $testimonial->client_name }}</h5>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $testimonial->position ?? 'N/A' }}</td>
                                    <td>{{ $testimonial->company ?? 'N/A' }}</td>
                                    <td>{{ Str::limit($testimonial->message, 50) }}</td>
                                    <td>
                                        @if($testimonial->is_featured)
                                            <span class="badge bg-success">Yes</span>
                                        @else
                                            <span class="badge bg-secondary">No</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="btn btn-primary btn-sm">
                                                <i class="mdi mdi-pencil"></i> Edit
                                            </a>
                                            <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" 
                                                  onsubmit="return confirm('Are you sure you want to delete this testimonial?');">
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
                                        <p class="text-muted mb-0">No testimonials found. <a href="{{ route('admin.testimonials.create') }}">Create one now</a></p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($testimonials->hasPages())
                    <div class="row mt-3">
                        <div class="col-12">
                            {{ $testimonials->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

