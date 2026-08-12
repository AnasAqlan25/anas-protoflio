<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Resume;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;

class ResumeController extends Controller
{
    public function edit()
    {
        $resume = Resume::latest()->first();
        return Inertia::render('Admin/ResumeEditor', [
            'resume' => $resume,
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'published' => 'boolean',
            // allow content to be sent as array or JSON string; we'll normalize below
            'content' => 'nullable',
        ]);

        $resume = Resume::latest()->first();
        if (! $resume) {
            $resume = Resume::create([]);
        }

        // handle file uploads
        if ($request->hasFile('profile_image')) {
            $path = $request->file('profile_image')->store('resumes', 'public');
            $resume->profile_image = $path;
        }

        if ($request->hasFile('resume_pdf')) {
            $path = $request->file('resume_pdf')->store('resumes', 'public');
            $resume->resume_pdf = $path;
        }

        // attach per-field uploaded files into the content JSON
        $content = $data['content'] ?? $resume->content ?? [];
        // normalize JSON string content (Inertia sometimes posts JSON-encoded strings)
        if (is_string($content)) {
            $decoded = json_decode($content, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $content = $decoded;
            }
        }
        $uploaded = $request->allFiles();
        foreach ($uploaded as $inputName => $file) {
            // skip global profile/resume handled above
            if (in_array($inputName, ['profile_image', 'resume_pdf'])) continue;

            $path = $file->store('resumes', 'public');
            $publicUrl = Storage::url($path);

            // walk content and attach file path where file_key matches input name
            foreach ($content as &$section) {
                if (isset($section['items']) && is_array($section['items'])) {
                    foreach ($section['items'] as &$item) {
                        if (isset($item['fields']) && is_array($item['fields'])) {
                            foreach ($item['fields'] as &$f) {
                                if (isset($f['file_key']) && $f['file_key'] === $inputName) {
                                    $f['file'] = $publicUrl;
                                    unset($f['file_key']);
                                }
                            }
                        }
                    }
                }

                if (isset($section['fields']) && is_array($section['fields'])) {
                    foreach ($section['fields'] as &$f) {
                        if (isset($f['file_key']) && $f['file_key'] === $inputName) {
                            $f['file'] = $publicUrl;
                            unset($f['file_key']);
                        }
                    }
                }
            }
            unset($section);
            unset($item);
            unset($f);
        }

        $resume->title = $data['title'] ?? $resume->title;
        $resume->published = $data['published'] ?? false;
        $resume->content = $content;

        $resume->save();

        return redirect()->back()->with('success', 'تم حفظ السيرة بنجاح');
    }
}
