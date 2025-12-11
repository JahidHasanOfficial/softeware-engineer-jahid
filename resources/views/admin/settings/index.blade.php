@extends('admin.layout')
@section('title', 'Settings')
@section('page-title', 'Site Settings')
@section('page-description', 'Manage your website settings')

@section('content')
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="row">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4">General Settings</h4>

                    <div class="mb-3">
                        <label class="form-label" for="site_title">Site Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('site_title') is-invalid @enderror" 
                               id="site_title" name="site_title" value="{{ old('site_title', $settings->site_title) }}" required>
                        @error('site_title')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="tagline">Tagline</label>
                        <input type="text" class="form-control @error('tagline') is-invalid @enderror" 
                               id="tagline" name="tagline" value="{{ old('tagline', $settings->tagline) }}"
                               placeholder="Your site tagline">
                        @error('tagline')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="logo">Site Logo</label>
                        @if($settings->logo)
                            <div class="mb-2">
                                <img src="{{ $settings->logo }}" 
                                     alt="Site Logo"
                                     class="img-thumbnail" style="max-width: 200px; max-height: 100px;">
                                <p class="text-muted mt-1">Current logo</p>
                            </div>
                        @endif
                        <input type="file" class="form-control @error('logo') is-invalid @enderror" 
                               id="logo" name="logo" accept="image/*"
                               onchange="previewImage(this, 'logo_preview')">
                        @error('logo')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                        <small class="form-text text-muted">Recommended size: 200x60px. Max size: 5MB</small>
                        <div id="logo_preview" class="mt-2"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="footer_text">Footer Text</label>
                        <textarea class="form-control @error('footer_text') is-invalid @enderror" 
                                  id="footer_text" name="footer_text" rows="3">{{ old('footer_text', $settings->footer_text) }}</textarea>
                        @error('footer_text')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body">
                    <h4 class="card-title mb-4">Contact Information</h4>

                    <div class="mb-3">
                        <label class="form-label" for="primary_email">Primary Email</label>
                        <input type="email" class="form-control @error('primary_email') is-invalid @enderror" 
                               id="primary_email" name="primary_email" value="{{ old('primary_email', $settings->primary_email) }}">
                        @error('primary_email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="phone">Phone</label>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                               id="phone" name="phone" value="{{ old('phone', $settings->phone) }}">
                        @error('phone')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="address">Address</label>
                        <textarea class="form-control @error('address') is-invalid @enderror" 
                                  id="address" name="address" rows="3">{{ old('address', $settings->address) }}</textarea>
                        @error('address')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body">
                    <h4 class="card-title mb-4">Files</h4>

                    <div class="mb-3">
                        <label class="form-label" for="resume_file">Resume File</label>
                        @if($settings->resume_file)
                            <div class="mb-2">
                                <a href="{{ $settings->resume_file }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="mdi mdi-file-document"></i> View Current Resume
                                </a>
                                <p class="text-muted mt-1">Current resume file</p>
                            </div>
                        @endif
                        <input type="file" class="form-control @error('resume_file') is-invalid @enderror" 
                               id="resume_file" name="resume_file" accept=".pdf,.doc,.docx">
                        @error('resume_file')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                        <small class="form-text text-muted">Accepted formats: PDF, DOC, DOCX. Max size: 10MB</small>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body">
                    <h4 class="card-title mb-4">Other Settings</h4>

                    <div class="mb-3">
                        <label class="form-label" for="timezone">Timezone</label>
                        <select class="form-select @error('timezone') is-invalid @enderror" 
                                id="timezone" name="timezone">
                            <option value="UTC" {{ old('timezone', $settings->timezone) == 'UTC' ? 'selected' : '' }}>UTC</option>
                            <option value="Asia/Dhaka" {{ old('timezone', $settings->timezone) == 'Asia/Dhaka' ? 'selected' : '' }}>Asia/Dhaka</option>
                            <option value="America/New_York" {{ old('timezone', $settings->timezone) == 'America/New_York' ? 'selected' : '' }}>America/New_York</option>
                            <option value="Europe/London" {{ old('timezone', $settings->timezone) == 'Europe/London' ? 'selected' : '' }}>Europe/London</option>
                        </select>
                        @error('timezone')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="mdi mdi-content-save"></i> Save Settings
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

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
            img.style.maxWidth = '200px';
            img.style.maxHeight = '100px';
            preview.appendChild(img);
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush

