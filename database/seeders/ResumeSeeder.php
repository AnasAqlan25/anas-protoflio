<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Resume;
use Carbon\Carbon;

class ResumeSeeder extends Seeder
{
    public function run(): void
    {
        $content = [
            [
                'id' => 1,
                'title' => 'البيانات الشخصية',
                'fields' => [
                    ['id' => 11, 'label' => 'الاسم', 'name' => 'name', 'type' => 'text', 'details' => '', 'value' => 'أنس محمد قائد عقلان'],
                    ['id' => 12, 'label' => 'الهاتف', 'name' => 'phone', 'type' => 'text', 'details' => '', 'value' => '+967781984707'],
                    ['id' => 13, 'label' => 'البريد', 'name' => 'email', 'type' => 'text', 'details' => '', 'value' => 'admin@anas-portfolio.test'],
                ],
            ],
            [
                'id' => 2,
                'title' => 'الدراسات',
                'fields' => [
                    ['id' => 21, 'label' => 'الدرجة', 'name' => 'degree', 'type' => 'text', 'details' => '', 'value' => 'ماجستير تقنية المعلومات'],
                    ['id' => 22, 'label' => 'المؤسسة', 'name' => 'institution', 'type' => 'text', 'details' => '', 'value' => 'جامعة صنعاء'],
                ],
            ],
            [
                'id' => 3,
                'title' => 'الخبرات',
                'fields' => [
                    ['id' => 31, 'label' => 'مطور ويب', 'name' => 'job1', 'type' => 'textarea', 'details' => '', 'value' => 'عملت على تطوير منصات تعليمية باستخدام Laravel وVue.js'],
                ],
            ],
            [
                'id' => 4,
                'title' => 'الهوايات',
                'fields' => [
                    ['id' => 41, 'label' => 'الهوايات', 'name' => 'hobbies', 'type' => 'textarea', 'details' => '', 'value' => 'قراءة، برمجة، كرة قدم'],
                ],
            ],
            [
                'id' => 5,
                'title' => 'الأعمال التطوعية',
                'fields' => [
                    ['id' => 51, 'label' => 'التطوع', 'name' => 'vol1', 'type' => 'textarea', 'details' => '', 'value' => 'مشاركة في ورش عمل لتعليم البرمجة'],
                ],
            ],
            [
                'id' => 6,
                'title' => 'المراجع',
                'fields' => [
                    ['id' => 61, 'label' => 'مرجع 1', 'name' => 'ref1', 'type' => 'text', 'details' => '', 'value' => 'د. أحمد - مدير سابق - 00967...'],
                ],
            ],
        ];

        Resume::create([
            'title' => 'سيرة أنس',
            'published' => true,
            'content' => $content,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }
}
