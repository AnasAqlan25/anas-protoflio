<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\ResumeTemplate;

class ResumeTemplateController extends Controller
{
    public function index()
    {
        $templates = ResumeTemplate::orderBy('id','desc')->get();
        return Inertia::render('Admin/TemplateIndex', ['templates' => $templates]);
    }

    public function create()
    {
        return Inertia::render('Admin/TemplateEditor', ['template' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:resume_templates,slug',
            'description' => 'nullable|string',
            'structure' => 'nullable',
        ]);

        if (isset($data['structure']) && is_string($data['structure'])) {
            $decoded = json_decode($data['structure'], true);
            $data['structure'] = $decoded ?: null;
        }

        $template = ResumeTemplate::create($data);

        return redirect()->route('admin.resume-templates.index');
    }

    public function edit(ResumeTemplate $resume_template)
    {
        return Inertia::render('Admin/TemplateEditor', ['template' => $resume_template]);
    }

    public function update(Request $request, ResumeTemplate $resume_template)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:resume_templates,slug,'.$resume_template->id,
            'description' => 'nullable|string',
            'structure' => 'nullable',
        ]);

        if (isset($data['structure']) && is_string($data['structure'])) {
            $decoded = json_decode($data['structure'], true);
            $data['structure'] = $decoded ?: null;
        }

        $resume_template->update($data);

        return redirect()->route('admin.resume-templates.index');
    }

    public function destroy(ResumeTemplate $resume_template)
    {
        $resume_template->delete();
        return redirect()->route('admin.resume-templates.index');
    }

    public function export(ResumeTemplate $resume_template)
    {
        $data = $resume_template->toArray();
        $name = 'template-' . $resume_template->id . '.json';
        return response()->streamDownload(function () use ($data) {
            echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }, $name, ['Content-Type' => 'application/json']);
    }
}
