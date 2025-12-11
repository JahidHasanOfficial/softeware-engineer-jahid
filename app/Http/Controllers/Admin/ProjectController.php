<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Media;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Services\ProjectService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function __construct(private readonly ProjectService $service)
    {
    }

    public function index()
    {
        $page = request()->get('page', 1);
        $cacheKey = "admin.projects.index.page.{$page}";
        
        $projects = Cache::remember($cacheKey, now()->addMinutes(10), function () {
            return Project::with('client')
                ->orderByDesc('created_at')
                ->paginate(10);
        });

        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        $clients = Client::orderBy('company')->get(['id', 'company']);
        return view('admin.projects.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = Auth::id();

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            $media = $this->handleImageUpload($request->file('featured_image'));
            $data['featured_media_id'] = $media->id;
        }

        $project = $this->service->create($data);

        // Handle multiple images upload
        if ($request->hasFile('project_images')) {
            $this->handleMultipleImages($request->file('project_images'), $project);
        }

        // Clear cache
        Cache::flush();

        return redirect()
            ->route('admin.projects.edit', $project)
            ->with('success', 'Project created successfully.');
    }

    public function edit(Project $project)
    {
        $clients = Client::orderBy('company')->get(['id', 'company']);
        $project->load('images.media');
        return view('admin.projects.edit', compact('project', 'clients'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $this->validated($request, $project->id);
        $data['user_id'] = $project->user_id ?? Auth::id();

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            $media = $this->handleImageUpload($request->file('featured_image'));
            $data['featured_media_id'] = $media->id;
        }

        $this->service->update($project, $data);

        // Handle multiple images upload
        if ($request->hasFile('project_images')) {
            $this->handleMultipleImages($request->file('project_images'), $project);
        }

        // Clear cache
        Cache::flush();

        return redirect()
            ->route('admin.projects.edit', $project)
            ->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        $this->service->delete($project);

        // Clear cache
        Cache::flush();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project deleted.');
    }

    public function deleteImage(ProjectImage $projectImage)
    {
        $projectId = $projectImage->project_id;
        $projectImage->delete();

        // Clear cache
        Cache::flush();

        return redirect()
            ->route('admin.projects.edit', $projectId)
            ->with('success', 'Image deleted successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validated(Request $request, ?int $projectId = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:projects,slug' . ($projectId ? ',' . $projectId : '')],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'client_id' => ['nullable', 'exists:clients,id'],
            'project_url' => ['nullable', 'url', 'max:500'],
            'repo_url' => ['nullable', 'url', 'max:500'],
            'status' => ['required', 'in:draft,in_progress,completed,archived'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'is_published' => ['sometimes', 'boolean'],
            'featured_image' => ['nullable', 'image', 'max:5120'], // 5MB max
            'project_images' => ['nullable', 'array'],
            'project_images.*' => ['image', 'max:5120'], // 5MB max per image
        ]);
    }

    protected function handleImageUpload($file): Media
    {
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $filepath = $file->storeAs('media', $filename, 'public');

        return Media::create([
            'user_id' => Auth::id(),
            'filename' => $file->getClientOriginalName(),
            'filepath' => $filepath,
            'mime' => $file->getMimeType(),
            'size' => $file->getSize(),
            'type' => 'image',
            'uploaded_at' => now(),
        ]);
    }

    protected function handleMultipleImages(array $files, Project $project): void
    {
        $maxSortOrder = ProjectImage::where('project_id', $project->id)->max('sort_order') ?? 0;

        foreach ($files as $index => $file) {
            $media = $this->handleImageUpload($file);
            
            ProjectImage::create([
                'project_id' => $project->id,
                'media_id' => $media->id,
                'image_path' => $media->filepath,
                'sort_order' => $maxSortOrder + $index + 1,
            ]);
        }
    }
}

