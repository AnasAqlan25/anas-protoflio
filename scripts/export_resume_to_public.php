<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Resume;

$r = Resume::latest()->first();
if (! $r) {
    echo "No resume found\n";
    exit(1);
}

$path = __DIR__ . '/../public/resume.json';
file_put_contents($path, json_encode($r->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo "Wrote resume to public/resume.json\n";
