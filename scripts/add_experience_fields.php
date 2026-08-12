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
    if (isset($sec['title']) && $sec['title'] === 'الخبرات') {
        // helper to check for field name
        $hasField = function($fields, $name) {
            if (! is_array($fields)) return false;
            foreach ($fields as $f) {
                if (isset($f['name']) && $f['name'] === $name) return true;
            }
            return false;
        };

        $envField = ['id' => uniqid(), 'label' => 'بيئة العمل', 'name' => 'environment', 'type' => 'text', 'details' => '', 'value' => ''];
        $durField = ['id' => uniqid(), 'label' => 'المدة الزمنية', 'name' => 'duration', 'type' => 'text', 'details' => '', 'value' => ''];

        // add to templateFields if present (repeatable)
        if (isset($sec['templateFields']) && is_array($sec['templateFields'])) {
            if (! $hasField($sec['templateFields'], 'environment')) {
                $sec['templateFields'][] = $envField;
            }
            if (! $hasField($sec['templateFields'], 'duration')) {
                $sec['templateFields'][] = $durField;
            }
        }

        // add to existing item fields
        if (isset($sec['items']) && is_array($sec['items'])) {
            foreach ($sec['items'] as &$item) {
                if (! $hasField($item['fields'], 'environment')) {
                    $item['fields'][] = array_merge($envField, ['id' => uniqid()]);
                }
                if (! $hasField($item['fields'], 'duration')) {
                    $item['fields'][] = array_merge($durField, ['id' => uniqid()]);
                }
            }
            unset($item);
        }

        // if non-repeatable, add to top-level fields
        if (isset($sec['fields']) && is_array($sec['fields'])) {
            if (! $hasField($sec['fields'], 'environment')) {
                $sec['fields'][] = $envField;
            }
            if (! $hasField($sec['fields'], 'duration')) {
                $sec['fields'][] = $durField;
            }
        }

        $changed = true;
    }
}

if ($changed) {
    $r->content = $c;
    $r->save();
    echo "Updated experiences section with environment and duration fields.\n";
} else {
    echo "No experiences section found to update.\n";
}
