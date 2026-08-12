<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Portfolio/Home', [
            'projects' => Project::query()->where('is_published', true)->orderBy('sort_order')->latest()->get(),
            'profile' => [
                'name' => 'أنس محمد قائد عقلان',
                'title' => 'مطور مواقع ومحلل أنظمة',
                'degree' => 'ماجستير تقنية المعلومات',
                'bio' => 'أحوّل الأفكار والمتطلبات إلى مواقع وأنظمة واضحة، عملية وقابلة للتوسع.',
            ],
        ]);
    }

    public function resume(Request $request): Response
    {
        // Placeholder for resume data. Later: load from DB (Resume model) and pass to view.
        return Inertia::render('Portfolio/Resume', [
            'resume' => null,
        ]);
    }
}
