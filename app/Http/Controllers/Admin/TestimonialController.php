<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TestimonialController extends Controller
{
    public function index()
    {
        $page = request()->get('page', 1);
        $cacheKey = "admin.testimonials.index.page.{$page}";
        
        $testimonials = Cache::remember($cacheKey, now()->addMinutes(10), function () {
            return Testimonial::with('user')
                ->orderByDesc('is_featured')
                ->orderBy('client_name')
                ->paginate(10);
        });

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonials.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = Auth::id();
        $data['is_featured'] = $request->has('is_featured');

        // Handle client image upload
        if ($request->hasFile('client_image')) {
            $media = $this->handleImageUpload($request->file('client_image'));
            $data['client_media_id'] = $media->id;
        }

        Testimonial::create($data);

        // Clear cache
        Cache::flush();

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Testimonial created successfully.');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $data = $this->validated($request);
        $data['is_featured'] = $request->has('is_featured');

        // Handle client image upload
        if ($request->hasFile('client_image')) {
            $media = $this->handleImageUpload($request->file('client_image'));
            $data['client_media_id'] = $media->id;
        }

        $testimonial->update($data);

        // Clear cache
        Cache::flush();

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Testimonial updated successfully.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();

        // Clear cache
        Cache::flush();

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Testimonial deleted successfully.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'client_name' => ['required', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'client_image' => ['nullable', 'image', 'max:5120'], // 5MB max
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
}

