<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('admin.profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'bio' => ['nullable', 'string'],
            'current_password' => ['nullable', 'required_with:password'],
            'password' => ['nullable', 'min:8', 'confirmed'],
            'profile_image' => ['nullable', 'image', 'max:5120'], // 5MB max
        ]);

        // Validate current password if trying to change password
        if ($request->filled('password')) {
            if (!Hash::check($data['current_password'], $user->password_hash)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.'])->withInput();
            }
            $data['password_hash'] = Hash::make($data['password']);
        }

        // Handle profile image upload
        if ($request->hasFile('profile_image')) {
            $media = $this->handleImageUpload($request->file('profile_image'));
            $data['profile_image'] = Storage::url($media->filepath);
        }

        unset($data['current_password'], $data['password']);

        $user->update($data);

        // Clear cache
        Cache::flush();

        return redirect()
            ->route('admin.profile.index')
            ->with('success', 'Profile updated successfully.');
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

