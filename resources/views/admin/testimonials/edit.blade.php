@extends('admin.layout')
@section('title', 'Edit Testimonial')
@section('page-title', 'Edit Testimonial')
@section('page-description', $testimonial->client_name)
@section('page-actions')
    <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary">
        <i class="mdi mdi-arrow-left"></i> Back to Testimonials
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

<form method="POST" action="{{ route('admin.testimonials.update', $testimonial) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="row">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4">Testimonial Details</h4>

                    <div class="mb-3">
                        <label class="form-label" for="client_image">Client Image</label>
                        @if($testimonial->clientMedia)
                            <div class="mb-2">
                                <img src="{{ Storage::url($testimonial->clientMedia->filepath) }}" 
                                     alt="{{ $testimonial->client_name }}"
                                     class="img-thumbnail rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                                <p class="text-muted mt-1">Current image: {{ $testimonial->clientMedia->filename }}</p>
                            </div>
                        @endif
                        <input type="file" class="form-control @error('client_image') is-invalid @enderror" 
                               id="client_image" name="client_image" accept="image/*"
                               onchange="previewImage(this, 'client_image_preview')">
                        @error('client_image')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                        <small class="form-text text-muted">Recommended size: 400x400px (square). Max size: 5MB</small>
                        <div id="client_image_preview" class="mt-2"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="client_name">Client Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('client_name') is-invalid @enderror" 
                               id="client_name" name="client_name" value="{{ old('client_name', $testimonial->client_name) }}" required>
                        @error('client_name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="position">Position</label>
                                <input type="text" class="form-control @error('position') is-invalid @enderror" 
                                       id="position" name="position" value="{{ old('position', $testimonial->position) }}">
                                @error('position')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="company">Company</label>
                                <input type="text" class="form-control @error('company') is-invalid @enderror" 
                                       id="company" name="company" value="{{ old('company', $testimonial->company) }}">
                                @error('company')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="message">Message <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('message') is-invalid @enderror" 
                                  id="message" name="message" rows="6" required>{{ old('message', $testimonial->message) }}</textarea>
                        @error('message')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input type="checkbox" class="form-check-input" id="is_featured" 
                                   name="is_featured" value="1" {{ old('is_featured', $testimonial->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_featured">Featured Testimonial</label>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="mdi mdi-content-save"></i> Save Changes
                        </button>
                        <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary">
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
            img.className = 'img-thumbnail rounded-circle';
            img.style.width = '150px';
            img.style.height = '150px';
            img.style.objectFit = 'cover';
            preview.appendChild(img);
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection

