@extends('admin.layout')
@section('title', 'Services')
@section('page-title', 'Services')
@section('page-description', 'Manage your services')
@section('page-actions')
    <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
        <i class="mdi mdi-plus"></i> Add New Service
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">All Services</h4>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Title</th>
                                <th scope="col">Icon</th>
                                <th scope="col">Price</th>
                                <th scope="col">Sort Order</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($services as $service)
                                <tr>
                                    <td>
                                        <h5 class="font-size-16 mb-0">{{ $service->title }}</h5>
                                        <p class="text-muted mb-0">{{ Str::limit($service->description ?? '', 50) }}</p>
                                    </td>
                                    <td>{{ $service->icon ?? 'N/A' }}</td>
                                    <td>{{ $service->price ? '$' . number_format($service->price, 2) : 'N/A' }}</td>
                                    <td>{{ $service->sort_order ?? 0 }}</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-primary btn-sm">
                                                <i class="mdi mdi-pencil"></i> Edit
                                            </a>
                                            <form method="POST" action="{{ route('admin.services.destroy', $service) }}" 
                                                  onsubmit="return confirm('Are you sure you want to delete this service?');">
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
                                    <td colspan="5" class="text-center py-4">
                                        <p class="text-muted mb-0">No services found. <a href="{{ route('admin.services.create') }}">Create one now</a></p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($services->hasPages())
                    <div class="row mt-3">
                        <div class="col-12">
                            {{ $services->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

