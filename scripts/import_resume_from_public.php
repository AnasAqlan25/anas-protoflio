<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Resume;

$path = __DIR__ . '/../public/resume.json';
if (! file_exists($path)) {
    echo "public/resume.json not found\n";
    exit(1);
}

$json = file_get_contents($path);
$data = json_decode($json, true);
if (! $data) {
    echo "Invalid JSON in public/resume.json\n";
    exit(1);
}

$resume = Resume::latest()->first() ?: new Resume();
$resume->title = $data['title'] ?? $resume->title;
$resume->published = $data['published'] ?? ($resume->published ?? false);
$resume->content = $data['content'] ?? $resume->content ?? [];

if (array_key_exists('profile_image', $data)) {
    $resume->profile_image = $data['profile_image'];
}
if (array_key_exists('resume_pdf', $data)) {
    $resume->resume_pdf = $data['resume_pdf'];
}

$resume->save();

echo "Imported resume id: {$resume->id}\n";
