<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class TagController extends Controller
{
    public function index()
    {
        $page = request()->get('page', 1);
        $cacheKey = "admin.tags.index.page.{$page}";
        
        $tags = Cache::remember($cacheKey, now()->addMinutes(10), function () {
            return Tag::orderBy('name')
                ->paginate(20);
        });

        return view('admin.tags.index', compact('tags'));
    }

    public function create()
    {
        return view('admin.tags.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        Tag::create($data);

        // Clear cache
        Cache::flush();

        return redirect()
            ->route('admin.tags.index')
            ->with('success', 'Tag created successfully.');
    }

    public function edit(Tag $tag)
    {
        return view('admin.tags.edit', compact('tag'));
    }

    public function update(Request $request, Tag $tag)
    {
        $data = $this->validated($request, $tag->id);
        
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        $tag->update($data);

        // Clear cache
        Cache::flush();

        return redirect()
            ->route('admin.tags.index')
            ->with('success', 'Tag updated successfully.');
    }

    public function destroy(Tag $tag)
    {
        $tag->posts()->detach();
        $tag->delete();

        // Clear cache
        Cache::flush();

        return redirect()
            ->route('admin.tags.index')
            ->with('success', 'Tag deleted successfully.');
    }

    protected function validated(Request $request, ?int $tagId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:tags,name' . ($tagId ? ',' . $tagId : '')],
            'slug' => ['nullable', 'string', 'max:255', 'unique:tags,slug' . ($tagId ? ',' . $tagId : '')],
        ]);
    }
}

