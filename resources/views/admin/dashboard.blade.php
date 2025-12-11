@extends('admin.layout')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-xl-3 col-md-6">
        <div class="card bg-primary mini-stat position-relative">
            <div class="card-body">
                <div class="mini-stat-desc">
                    <h5 class="text-uppercase verti-label font-size-16 text-white-50">Projects</h5>
                    <div class="text-white">
                        <h5 class="text-uppercase font-size-16 text-white-50">Total Projects</h5>
                        <h3 class="mb-3 text-white">{{ $total_projects ?? 0 }}</h3>
                        <div class="">
                            <span class="badge bg-light text-info"> Active </span> <span class="ms-2">Projects</span>
                        </div>
                    </div>
                    <div class="mini-stat-icon">
                        <i class="mdi mdi-folder-multiple display-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Col -->

    <div class="col-xl-3 col-md-6">
        <div class="card bg-success mini-stat position-relative">
            <div class="card-body">
                <div class="mini-stat-desc">
                    <h5 class="text-uppercase verti-label font-size-16 text-white-50">Posts</h5>
                    <div class="text-white">
                        <h5 class="text-uppercase font-size-16 text-white-50">Published Posts</h5>
                        <h3 class="mb-3 text-white">{{ $total_posts ?? 0 }}</h3>
                        <div class="">
                            <span class="badge bg-light text-info"> Published </span> <span class="ms-2">Posts</span>
                        </div>
                    </div>
                    <div class="mini-stat-icon">
                        <i class="mdi mdi-file-document-multiple display-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Col -->

    <div class="col-xl-3 col-md-6">
        <div class="card bg-warning mini-stat position-relative">
            <div class="card-body">
                <div class="mini-stat-desc">
                    <h5 class="text-uppercase verti-label font-size-16 text-white-50">Clients</h5>
                    <div class="text-white">
                        <h5 class="text-uppercase font-size-16 text-white-50">Total Clients</h5>
                        <h3 class="mb-3 text-white">{{ $total_clients ?? 0 }}</h3>
                        <div class="">
                            <span class="badge bg-light text-info"> Active </span> <span class="ms-2">Clients</span>
                        </div>
                    </div>
                    <div class="mini-stat-icon">
                        <i class="mdi mdi-account-group display-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Col -->

    <div class="col-xl-3 col-md-6">
        <div class="card bg-info mini-stat position-relative">
            <div class="card-body">
                <div class="mini-stat-desc">
                    <h5 class="text-uppercase verti-label font-size-16 text-white-50">Services</h5>
                    <div class="text-white">
                        <h5 class="text-uppercase font-size-16 text-white-50">Total Services</h5>
                        <h3 class="mb-3 text-white">{{ $total_services ?? 0 }}</h3>
                        <div class="">
                            <span class="badge bg-light text-info"> Available </span> <span class="ms-2">Services</span>
                        </div>
                    </div>
                    <div class="mini-stat-icon">
                        <i class="mdi mdi-briefcase-check display-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Col -->
</div>
<!-- End Row -->

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">Recent Projects</h4>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Title</th>
                                <th scope="col">Status</th>
                                <th scope="col">Client</th>
                                <th scope="col">Created</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_projects ?? [] as $project)
                                <tr>
                                    <td>
                                        <h5 class="font-size-16 mb-0">{{ $project->title }}</h5>
                                        <p class="text-muted mb-0">{{ Str::limit($project->description ?? '', 50) }}</p>
                                    </td>
                                    <td>
                                        @if($project->status ?? false)
                                            <span class="badge bg-success">Published</span>
                                        @else
                                            <span class="badge bg-warning">Draft</span>
                                        @endif
                                    </td>
                                    <td>{{ $project->client->company ?? $project->client->name ?? 'N/A' }}</td>
                                    <td>{{ optional($project->created_at)->format('M d, Y') ?? 'N/A' }}</td>
                                    <td>
                                        <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-primary btn-sm">Edit</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">No projects found. <a href="{{ route('admin.projects.create') }}">Create one now</a></td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- End Col -->
</div>
<!-- End Row -->

<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">Recent Posts</h4>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Title</th>
                                <th scope="col">Status</th>
                                <th scope="col">Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_posts ?? [] as $post)
                                <tr>
                                    <td>
                                        <h5 class="font-size-16 mb-0">{{ $post->title }}</h5>
                                    </td>
                                    <td>
                                        <span class="badge bg-success">Published</span>
                                    </td>
                                    <td>{{ optional($post->created_at)->format('M d, Y') ?? 'N/A' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">No posts found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- End Col -->

    <div class="col-xl-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">Recent Clients</h4>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_clients ?? [] as $client)
                                <tr>
                                    <td>
                                        <h5 class="font-size-16 mb-0">{{ $client->name }}</h5>
                                    </td>
                                    <td>{{ $client->email ?? 'N/A' }}</td>
                                    <td>{{ optional($client->created_at)->format('M d, Y') ?? 'N/A' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">No clients found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- End Col -->
</div>
<!-- End Row -->
@endsection

@push('scripts')
<!-- Peity JS -->
<script src="{{ asset('assets/libs/peity/jquery.peity.min.js') }}"></script>

<!-- Morris JS -->
<script src="{{ asset('assets/libs/morris.js/morris.min.js') }}"></script>
<script src="{{ asset('assets/libs/raphael/raphael.min.js') }}"></script>

<!-- Dashboard init JS -->
<script src="{{ asset('assets/js/pages/dashboard.init.js') }}"></script>
@endpush
