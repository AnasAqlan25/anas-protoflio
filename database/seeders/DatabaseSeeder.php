<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@anas-portfolio.test'],
            ['name' => 'أنس محمد قائد عقلان', 'password' => Hash::make('ChangeMe123!')]
        );

        $projects = [
            ['title' => 'منصة تعليمية ذكية', 'slug' => 'smart-learning-platform', 'category' => 'تطوير مواقع', 'summary' => 'منصة لإدارة الطلاب والمسارات والاختبارات والتقارير.', 'technologies' => ['Laravel', 'Vue.js', 'MySQL'], 'is_featured' => true],
            ['title' => 'تحليل نظام إدارة المدارس', 'slug' => 'school-system-analysis', 'category' => 'تحليل أنظمة', 'summary' => 'تحليل المتطلبات وتدفق العمليات لنظام قابل للتوسع.', 'technologies' => ['UML', 'BPMN', 'Requirements'], 'is_featured' => true],
            ['title' => 'لوحة متابعة الأداء', 'slug' => 'performance-dashboard', 'category' => 'لوحات تحكم', 'summary' => 'لوحة مرئية تساعد الإدارة على متابعة المؤشرات.', 'technologies' => ['Vue.js', 'Charts', 'Laravel'], 'is_featured' => true],
        ];
        foreach ($projects as $project) Project::updateOrCreate(['slug' => $project['slug']], $project);
    }
}
