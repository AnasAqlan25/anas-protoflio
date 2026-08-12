<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\ResumeEntry;
use App\Models\ResumeTemplate;
use Illuminate\Support\Facades\Storage;

class ResumeEntryController extends Controller
{
    public function index()
    {
        $entries = ResumeEntry::with('template')->orderBy('id','desc')->get();
        return Inertia::render('Admin/EntryIndex', ['entries' => $entries]);
    }

    public function publish(Request $request, ResumeEntry $resume_entry)
    {
        $resume_entry->published = !$resume_entry->published;
        $resume_entry->save();
        return redirect()->route('admin.resume-entries.index');
    }

    public function create()
    {
        $templates = ResumeTemplate::all();
        return Inertia::render('Admin/EntryEditor', ['entry' => null, 'templates' => $templates]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'resume_template_id' => 'nullable|exists:resume_templates,id',
            'title' => 'nullable|string|max:255',
            'published' => 'boolean',
            'content' => 'nullable',
        ]);

        // handle profile_image and resume_pdf if uploaded
        if ($request->hasFile('profile_image')) {
            $path = $request->file('profile_image')->store('resumes', 'public');
            $data['profile_image'] = Storage::url($path);
        }
        if ($request->hasFile('resume_pdf')) {
            $path = $request->file('resume_pdf')->store('resumes', 'public');
            $data['resume_pdf'] = Storage::url($path);
        }

        if (is_string($data['content'] ?? null)) {
            $decoded = json_decode($data['content'], true);
            $data['content'] = $decoded ?: null;
        }

        $entry = ResumeEntry::create($data);

        // handle other attached files referenced by file_key in content
        foreach ($request->allFiles() as $k => $file) {
            if (in_array($k, ['profile_image', 'resume_pdf'])) continue;
            $key = $request->input(str_replace('_file', '_file_key', $k));
            // if key provided, inject URL into content
            if ($key && $entry->content) {
                $url = Storage::url($file->store('resumes', 'public'));
                // search content for matching file_key and set file
                $content = $entry->content;
                array_walk_recursive($content, function (&$v, $k2) use ($key, $url, &$content) {
                    // not modifying here, will handle below
                });

                // simple recursive replace helper
                $content = $this->replaceFileKeyInContent($content, $key, $url);
                $entry->content = $content;
                $entry->save();
            }
        }

        return redirect()->route('admin.resume-entries.index');
    }

    protected function replaceFileKeyInContent($content, $key, $url)
    {
        if (is_array($content)) {
            foreach ($content as $idx => $val) {
                if (is_array($val)) {
                    $content[$idx] = $this->replaceFileKeyInContent($val, $key, $url);
                } else {
                    if ($val === $key) {
                        $content[$idx] = $url;
                    }
                }
            }
        }
        return $content;
    }

    public function edit(ResumeEntry $resume_entry)
    {
        $templates = ResumeTemplate::all();
        return Inertia::render('Admin/EntryEditor', ['entry' => $resume_entry, 'templates' => $templates]);
    }

    public function update(Request $request, ResumeEntry $resume_entry)
    {
        $data = $request->validate([
            'resume_template_id' => 'nullable|exists:resume_templates,id',
            'title' => 'nullable|string|max:255',
            'published' => 'boolean',
            'content' => 'nullable',
        ]);

        if ($request->hasFile('profile_image')) {
            $path = $request->file('profile_image')->store('resumes', 'public');
            $data['profile_image'] = Storage::url($path);
        }
        if ($request->hasFile('resume_pdf')) {
            $path = $request->file('resume_pdf')->store('resumes', 'public');
            $data['resume_pdf'] = Storage::url($path);
        }

        if (is_string($data['content'] ?? null)) {
            $decoded = json_decode($data['content'], true);
            $data['content'] = $decoded ?: null;
        }

        $resume_entry->update($data);

        // handle other files similar to store
        foreach ($request->allFiles() as $k => $file) {
            if (in_array($k, ['profile_image', 'resume_pdf'])) continue;
            $key = $request->input(str_replace('_file', '_file_key', $k));
            if ($key && $resume_entry->content) {
                $url = Storage::url($file->store('resumes', 'public'));
                $content = $this->replaceFileKeyInContent($resume_entry->content, $key, $url);
                $resume_entry->content = $content;
                $resume_entry->save();
            }
        }

        return redirect()->route('admin.resume-entries.index');
    }

    public function destroy(ResumeEntry $resume_entry)
    {
        // delete associated files (profile_image, resume_pdf, and files referenced in content)
        $this->deleteAssociatedFiles($resume_entry);
        $resume_entry->delete();
        return redirect()->route('admin.resume-entries.index');
    }

    public function export(ResumeEntry $resume_entry)
    {
        $data = $resume_entry->toArray();
        $name = 'resume-entry-' . $resume_entry->id . '.json';
        return response()->streamDownload(function () use ($data) {
            echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }, $name, ['Content-Type' => 'application/json']);
    }

    protected function deleteAssociatedFiles(ResumeEntry $entry)
    {
        // remove profile_image and resume_pdf if present
        $paths = [];
        if ($entry->profile_image) $paths[] = $this->pathFromStorageUrl($entry->profile_image);
        if ($entry->resume_pdf) $paths[] = $this->pathFromStorageUrl($entry->resume_pdf);

        // scan content for storage URLs
        $content = $entry->content;
        $this->collectFileUrlsFromContent($content, $paths);

        foreach ($paths as $p) {
            if (!$p) continue;
            try {
                Storage::disk('public')->delete($p);
            } catch (\Throwable $e) {
                // ignore delete errors
            }
        }
    }

    protected function collectFileUrlsFromContent($content, array &$paths)
    {
        if (is_array($content)) {
            foreach ($content as $v) {
                if (is_array($v)) $this->collectFileUrlsFromContent($v, $paths);
                else if (is_string($v) && (str_contains($v, '/storage/') || str_contains($v, '://'))) {
                    $paths[] = $this->pathFromStorageUrl($v);
                }
            }
        }
    }

    protected function pathFromStorageUrl($url)
    {
        if (!$url) return null;
        // if full URL contains '/storage/', extract after it
        $pos = strpos($url, '/storage/');
        if ($pos !== false) return substr($url, $pos + strlen('/storage/'));
        // if Storage::url returned leading storage path
        $parsed = parse_url($url, PHP_URL_PATH);
        if ($parsed && strpos($parsed, '/storage/') !== false) {
            return substr($parsed, strpos($parsed, '/storage/') + strlen('/storage/'));
        }
        return null;
    }
}
