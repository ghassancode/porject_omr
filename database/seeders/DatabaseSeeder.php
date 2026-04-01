<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // DB::statement('SET FOREIGN_KEY_CHECKS=0');

        $this->call([
            SectionSeeder::class,
            UserSeeder::class,
            ProductSeeder::class,
            ProductCommentsSeeder::class,
            CartSeeder::class,
        ]);

        // إعادة تفعيل فحص المفاتيح الأجنبية
        // DB::statement('SET FOREIGN_KEY_CHECKS=1');
        
        $this->command->info('✅ تمت عملية Seeding بنجاح!');
    }
}
