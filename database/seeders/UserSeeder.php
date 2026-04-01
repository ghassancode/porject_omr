<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // تنظيف الجدول
        User::truncate();
        // إنشاء المدير
        User::create([
            'name' => 'مدير النظام',
            'mobile' => '0932477721',
            'address' => 'الرياض - حي العليا',
            'name_market' => 'متجر مواد البناء المركزي',
            'is_active' =>true,
            'email' => 'admin@store.com',
            'password' => Hash::make('123123123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // إنشاء محرر
        User::create([
            'name' => 'محرر المحتوى',
            'mobile' => '0932516412',
            'address' => 'جدة - حي الصفا',
            'name_market' => 'متبر الإبداع',
            'is_active' =>true,
            'email' => 'editor@store.com',
            'password' => Hash::make('123123123'),
            'role' => 'editor',
            'email_verified_at' => now(),
        ]);

        // إنشاء عملاء
        $customers = [
            [
                'name' => 'أحمد محمد',
                'mobile' => '0931111111',
                'address' => 'الدمام - حي الجوهرة',
                'name_market' => 'مؤسسة أحمد للمقاولات',
                'is_active' =>true,
                'email' => 'ahmed@customer.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'سعيد خالد',
                'mobile' => '0932222222',
                'address' => 'الرياض - حي النخيل',
                'name_market' => 'شركة سعيد للمقاولات',
                'is_active' =>true,
                'email' => 'saied@customer.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'ماجد عبدالله',
                'mobile' => '0933333333',
                'address' => 'مكة - حي العزيزية',
                'name_market' => 'مؤسسة ماجد للبناء',
                'is_active' =>true,
                'email' => 'majed@customer.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'فهد العتيبي',
                'mobile' => '0934444444',
                'address' => 'الطائف - حي الشفا',
                'name_market' => 'مكتب فهد الهندسي',
                'is_active' =>true,
                'email' => 'fahad@customer.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'ناصر القحطاني',
                'mobile' => '0935555555',
                'address' => 'أبها - حي النهضة',
                'name_market' => 'شركة ناصر للمقاولات العامة',
                'is_active' =>true,
                'email' => 'nasser@customer.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'email_verified_at' => now(),
            ],
        ];

        foreach ($customers as $customer) {
            User::create($customer);
        }

        // إنشاء 20 عميل عشوائي باستخدام Factory
        // \App\Models\User::factory(20)->create([
        //     'role' => 'user',
        // ]);

        $this->command->info('✅ تم إنشاء 27 مستخدم بنجاح (2 مسؤولين + 5 عملاء أساسيين + 20 عشوائي)!');
    }
}
