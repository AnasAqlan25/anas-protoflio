<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $projects = Project::query()->latest()->get();

        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'total' => $projects->count(),
                'published' => $projects->where('is_published', true)->count(),
                'drafts' => $projects->where('is_published', false)->count(),
                'featured' => $projects->where('is_featured', true)->count(),
            ],
            'recentProjects' => $projects->take(5)->map(function ($project) {
                return [
                    'id' => $project->id,
                    'title' => $project->title,
                    'category' => $project->category,
                    'status' => $project->is_published ? 'منشور' : 'مسودة',
                    'featured' => $project->is_featured,
                    'updated_at' => $project->updated_at?->format('Y-m-d'),
                ];
            }),
        ]);
    }
}
