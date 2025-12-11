<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'file' => ['required', 'image', 'max:5120'], // 5MB max
        ]);

        $file = $request->file('file');
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $filepath = $file->storeAs('media', $filename, 'public');

        $media = Media::create([
            'user_id' => Auth::id(),
            'filename' => $file->getClientOriginalName(),
            'filepath' => $filepath,
            'mime' => $file->getMimeType(),
            'size' => $file->getSize(),
            'type' => 'image',
            'uploaded_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'media' => [
                'id' => $media->id,
                'url' => Storage::url($filepath),
                'filename' => $media->filename,
            ],
        ]);
    }

    public function index()
    {
        $media = Media::where('type', 'image')
            ->orderByDesc('uploaded_at')
            ->paginate(20);

        return view('admin.media.index', compact('media'));
    }
}

