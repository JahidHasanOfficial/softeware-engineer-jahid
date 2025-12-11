@extends('admin.layout')
@section('title', 'Edit Project')
@section('page-title', 'Edit Project')
@section('page-description', $project->title)
@section('page-actions')
    <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">
        <i class="mdi mdi-arrow-left"></i> Back to Projects
    </a>
@endsection

@section('content')
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.projects.update', $project) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="row">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4">Project Details</h4>

                    <div class="mb-3">
                        <label class="form-label" for="featured_image">Featured Image</label>
                        @if($project->featuredMedia)
                            <div class="mb-2">
                                <img src="{{ Storage::url($project->featuredMedia->filepath) }}" 
                                     alt="{{ $project->featuredMedia->alt_text ?? $project->title }}"
                                     class="img-thumbnail" style="max-width: 300px; max-height: 200px;">
                                <p class="text-muted mt-1">Current image: {{ $project->featuredMedia->filename }}</p>
                            </div>
                        @endif
                        <input type="file" class="form-control @error('featured_image') is-invalid @enderror" 
                               id="featured_image" name="featured_image" accept="image/*"
                               onchange="previewImage(this, 'featured_image_preview')">
                        @error('featured_image')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                        <small class="form-text text-muted">Recommended size: 1200x800px. Max size: 5MB</small>
                        <div id="featured_image_preview" class="mt-2"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="title">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title', $project->title) }}" required>
                        @error('title')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="slug">Slug</label>
                        <input type="text" class="form-control @error('slug') is-invalid @enderror" 
                               id="slug" name="slug" value="{{ old('slug', $project->slug) }}" 
                               placeholder="Auto-generated if empty">
                        @error('slug')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="short_description">Short Description</label>
                        <textarea class="form-control @error('short_description') is-invalid @enderror" 
                                  id="short_description" name="short_description" rows="3">{{ old('short_description', $project->short_description) }}</textarea>
                        @error('short_description')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="description">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="8">{{ old('description', $project->description) }}</textarea>
                        @error('description')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Project Images</label>
                        
                        @if($project->images && $project->images->count() > 0)
                            <div class="mb-3">
                                <h6 class="mb-2">Existing Images:</h6>
                                <div class="d-flex flex-wrap gap-2 mb-3">
                                    @foreach($project->images as $image)
                                        <div class="position-relative" style="width: 150px; height: 150px;">
                                            @if($image->media)
                                                <img src="{{ Storage::url($image->media->filepath) }}" 
                                                     alt="{{ $image->caption ?? 'Project image' }}"
                                                     class="img-thumbnail" style="width: 100%; height: 100%; object-fit: cover;">
                                            @elseif($image->image_path)
                                                <img src="{{ Storage::url($image->image_path) }}" 
                                                     alt="{{ $image->caption ?? 'Project image' }}"
                                                     class="img-thumbnail" style="width: 100%; height: 100%; object-fit: cover;">
                                            @endif
                                            <form method="POST" action="{{ route('admin.projects.images.destroy', $image) }}" 
                                                  class="position-absolute top-0 end-0 m-1"
                                                  onsubmit="return confirm('Delete this image?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm p-1">
                                                    <i class="mdi mdi-delete"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <label class="form-label" for="project_images">Add More Images</label>
                        <input type="file" class="form-control @error('project_images.*') is-invalid @enderror" 
                               id="project_images" name="project_images[]" accept="image/*" multiple
                               onchange="previewMultipleImages(this, 'project_images_preview')">
                        @error('project_images.*')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                        <small class="form-text text-muted">You can select multiple images. Max size: 5MB per image</small>
                        <div id="project_images_preview" class="mt-3 d-flex flex-wrap gap-2"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4">Project Settings</h4>

                    <div class="mb-3">
                        <label class="form-label" for="client_id">Client</label>
                        <select class="form-select @error('client_id') is-invalid @enderror" 
                                id="client_id" name="client_id">
                            <option value="">-- None --</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}" {{ old('client_id', $project->client_id) == $client->id ? 'selected' : '' }}>
                                    {{ $client->company }}
                                </option>
                            @endforeach
                        </select>
                        @error('client_id')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="status">Status <span class="text-danger">*</span></label>
                        <select class="form-select @error('status') is-invalid @enderror" 
                                id="status" name="status" required>
                            @foreach(['draft' => 'Draft', 'in_progress' => 'In Progress', 'completed' => 'Completed', 'archived' => 'Archived'] as $key => $label)
                                <option value="{{ $key }}" {{ old('status', $project->status) === $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="project_url">Project URL</label>
                        <input type="url" class="form-control @error('project_url') is-invalid @enderror" 
                               id="project_url" name="project_url" value="{{ old('project_url', $project->project_url) }}" 
                               placeholder="https://example.com">
                        @error('project_url')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="repo_url">Repository URL</label>
                        <input type="url" class="form-control @error('repo_url') is-invalid @enderror" 
                               id="repo_url" name="repo_url" value="{{ old('repo_url', $project->repo_url) }}" 
                               placeholder="https://github.com/...">
                        @error('repo_url')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="start_date">Start Date</label>
                        <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                               id="start_date" name="start_date" 
                               value="{{ old('start_date', optional($project->start_date)->format('Y-m-d')) }}">
                        @error('start_date')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="end_date">End Date</label>
                        <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                               id="end_date" name="end_date" 
                               value="{{ old('end_date', optional($project->end_date)->format('Y-m-d')) }}">
                        @error('end_date')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="budget">Budget</label>
                        <input type="number" step="0.01" class="form-control @error('budget') is-invalid @enderror" 
                               id="budget" name="budget" value="{{ old('budget', $project->budget) }}" placeholder="0.00">
                        @error('budget')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input type="checkbox" class="form-check-input" id="is_published" 
                                   name="is_published" value="1" {{ old('is_published', $project->is_published) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_published">Published</label>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="mdi mdi-content-save"></i> Save Changes
                        </button>
                        <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">
                            Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    preview.innerHTML = '';
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.className = 'img-thumbnail';
            img.style.maxWidth = '300px';
            img.style.maxHeight = '200px';
            preview.appendChild(img);
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function previewMultipleImages(input, previewId) {
    const preview = document.getElementById(previewId);
    preview.innerHTML = '';
    
    if (input.files && input.files.length > 0) {
        Array.from(input.files).forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'position-relative';
                div.style.width = '150px';
                div.style.height = '150px';
                
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'img-thumbnail';
                img.style.width = '100%';
                img.style.height = '100%';
                img.style.objectFit = 'cover';
                
                const badge = document.createElement('span');
                badge.className = 'badge bg-primary position-absolute top-0 end-0 m-1';
                badge.textContent = (index + 1);
                
                div.appendChild(img);
                div.appendChild(badge);
                preview.appendChild(div);
            }
            reader.readAsDataURL(file);
        });
    }
}
</script>
@endpush
@endsection
