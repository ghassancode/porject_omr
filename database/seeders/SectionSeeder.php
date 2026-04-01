<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Section;

class SectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // الأقسام الرئيسية
        $sections = [
            [
                'name' => 'الألعاب الإلكترونية',
                'title' => 'ألعاب إلكترونية وأجهزة ألعاب حديثة',
                'slug' => 'electronic-games',
                'photo' => null,
            ],
            [
                'name' => 'الألعاب التعليمية',
                'title' => 'ألعاب تعليمية تنمي مهارات الأطفال',
                'slug' => 'educational-toys',
                'photo' => null,
            ],
            [
                'name' => 'القرطاسية المدرسية',
                'title' => 'مستلزمات مدرسية وقرطاسية تعليمية',
                'slug' => 'school-stationery',
                'photo' => null,
            ],
            [
                'name' => 'قرطاسية المكتب',
                'title' => 'مستلزمات مكتبية وأدوات كتابة',
                'slug' => 'office-stationery',
                'photo' => null,
            ],
        ];

        foreach ($sections as $section) {
            Section::create($section);
        }

        // أقسام فرعية للألعاب الإلكترونية
        $electronicGames = Section::where('slug', 'electronic-games')->first();
        $subElectronicGames = [
            [
                'name' => 'أجهزة ألعاب',
                'title' => 'أجهزة ألعاب بلايستيشن وإكس بوكس',
                'slug' => 'gaming-consoles',
                'photo' => null,
                'parent_id' => $electronicGames->id,
            ],
            [
                'name' => 'ألعاب الفيديو',
                'title' => 'ألعاب فيديو وأقراص ألعاب',
                'slug' => 'video-games',
                'photo' => null,
                'parent_id' => $electronicGames->id,
            ],
            [
                'name' => 'ملحقات الألعاب',
                'title' => 'وحدات تحكم وملحقات ألعاب',
                'slug' => 'gaming-accessories',
                'photo' => null,
                'parent_id' => $electronicGames->id,
            ],
        ];

       

        
     

        $this->command->info('تم إنشاء ' . Section::count() . ' قسم للألعاب والقرطاسية بنجاح!');
    }
}