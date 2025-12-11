<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Cache::remember('site.settings', now()->addHours(24), function () {
            $settings = SiteSetting::first();
            if (!$settings) {
                $settings = SiteSetting::create([
                    'site_title' => config('app.name'),
                    'tagline' => '',
                    'timezone' => config('app.timezone'),
                ]);
            }
            return $settings;
        });
        
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $settings = SiteSetting::first();
        
        if (!$settings) {
            $settings = new SiteSetting();
        }

        $data = $request->validate([
            'site_title' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:500'],
            'logo' => ['nullable', 'image', 'max:5120'], // 5MB max
            'resume_file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'], // 10MB max
            'primary_email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'footer_text' => ['nullable', 'string'],
            'timezone' => ['nullable', 'string', 'max:50'],
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $media = $this->handleImageUpload($request->file('logo'));
            $data['logo'] = Storage::url($media->filepath);
        }

        // Handle resume file upload
        if ($request->hasFile('resume_file')) {
            $file = $request->file('resume_file');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $filepath = $file->storeAs('files', $filename, 'public');
            $data['resume_file'] = Storage::url($filepath);
        }

        $settings->fill($data);
        $settings->save();

        // Clear cache
        Cache::forget('site.settings');
        Cache::flush();

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Settings updated successfully.');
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

