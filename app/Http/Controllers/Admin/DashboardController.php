<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        $cacheKey = 'admin.dashboard.stats';
        $cacheDuration = now()->addMinutes(15); // Cache for 15 minutes

        $stats = Cache::remember($cacheKey, $cacheDuration, function () {
            return [
                'total_projects' => Project::count(),
                'published_projects' => Project::where('is_published', true)->count(),
                'total_posts' => Post::count(),
                'published_posts' => Post::where('status', 'published')->count(),
                'total_clients' => Client::count(),
                'total_services' => Service::count(),
                'recent_projects' => Project::with('client')
                    ->orderByDesc('created_at')
                    ->take(5)
                    ->get(),
                'recent_posts' => Post::with('user')
                    ->orderByDesc('created_at')
                    ->take(5)
                    ->get(),
                'recent_clients' => Client::orderByDesc('created_at')
                    ->take(5)
                    ->get(),
            ];
        });

        return view('admin.dashboard', $stats);
    }
}

