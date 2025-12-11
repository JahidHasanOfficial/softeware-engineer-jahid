<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        $page = request()->get('page', 1);
        $cacheKey = "admin.posts.index.page.{$page}";
        
        $posts = Cache::remember($cacheKey, now()->addMinutes(10), function () {
            return Post::with('user')
                ->orderByDesc('created_at')
                ->paginate(10);
        });

        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        $tags = Tag::orderBy('name')->get();
        return view('admin.posts.create', compact('tags'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }
        
        $data['user_id'] = Auth::id();
        
        if ($data['status'] === 'published' && !$data['published_at']) {
            $data['published_at'] = now();
        }

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            $media = $this->handleImageUpload($request->file('featured_image'));
            $data['featured_media_id'] = $media->id;
        }

        $post = Post::create($data);
        
        if ($request->has('tags')) {
            $post->tags()->sync($request->tags);
        }

        // Clear cache
        Cache::flush();

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Post created successfully.');
    }

    public function edit(Post $post)
    {
        $tags = Tag::orderBy('name')->get();
        return view('admin.posts.edit', compact('post', 'tags'));
    }

    public function update(Request $request, Post $post)
    {
        $data = $this->validated($request, $post->id);
        
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }
        
        if ($data['status'] === 'published' && !$post->published_at) {
            $data['published_at'] = now();
        }

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            $media = $this->handleImageUpload($request->file('featured_image'));
            $data['featured_media_id'] = $media->id;
        }

        $post->update($data);
        
        if ($request->has('tags')) {
            $post->tags()->sync($request->tags);
        } else {
            $post->tags()->detach();
        }

        // Clear cache
        Cache::flush();

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Post updated successfully.');
    }

    public function destroy(Post $post)
    {
        $post->tags()->detach();
        $post->delete();

        // Clear cache
        Cache::flush();

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Post deleted successfully.');
    }

    protected function validated(Request $request, ?int $postId = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:posts,slug' . ($postId ? ',' . $postId : '')],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,published'],
            'published_at' => ['nullable', 'date'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['exists:tags,id'],
            'featured_image' => ['nullable', 'image', 'max:5120'], // 5MB max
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

