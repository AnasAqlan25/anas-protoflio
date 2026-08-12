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
$c = $r->content;
$changed = false;
foreach ($c as &$sec) {
    if (isset($sec['title']) && $sec['title'] === 'الدراسات') {
        $template = [
            ['id' => uniqid(), 'label' => 'اسم التخصص', 'name' => 'specialization', 'type' => 'text', 'details' => '', 'value' => ''],
            ['id' => uniqid(), 'label' => 'اسم الجامعة', 'name' => 'institution', 'type' => 'text', 'details' => '', 'value' => ''],
            ['id' => uniqid(), 'label' => 'التاريخ', 'name' => 'study_date', 'type' => 'date', 'details' => '', 'value' => ''],
        ];
        $sec['templateFields'] = $template;
        $sec['items'] = [
            ['id' => uniqid(), 'fields' => array_map(function ($f) { $nf = $f; $nf['id'] = uniqid(); return $nf; }, $template)],
        ];
        $sec['fields'] = [];
        $changed = true;
    }
}
if ($changed) {
    $r->content = $c;
    $r->save();
    echo "Updated resume studies section.\n";
} else {
    echo "No Studies section found to update.\n";
}
