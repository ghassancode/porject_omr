<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductComments;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductCommentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::where('role', 'user')->get();
        $products = Product::where('comments_enabled', true)->get();

        if ($users->isEmpty() || $products->isEmpty()) {
            $this->command->warn('لا يمكن إنشاء التعليقات: يجب أن يكون هناك مستخدمين ومنتجات أولاً');
            return;
        }

        $comments = [
            // تعليقات على الألعاب الإلكترونية
            [
                'product_id' => $products->where('code', 'GAME-PS5-001')->first()->id ?? $products->first()->id,
                'user_id' => $users->first()->id,
                'comment' => 'جهاز رائع، الألعاب سلسة والجرافيك مذهل',
                'rating' => 5,
                'is_active' => true,
            ],
            [
                'product_id' => $products->where('code', 'GAME-XBOX-X')->first()->id ?? $products->first()->id,
                'user_id' => $users->get(1)->id,
                'comment' => 'جهاز قوي وسعره مناسب مقارنة بالأداء',
                'rating' => 4,
                'is_active' => true,
            ],
            [
                'product_id' => $products->where('code', 'GAME-NINTENDO')->first()->id ?? $products->first()->id,
                'user_id' => $users->get(2)->id,
                'comment' => 'مثالي للأطفال، خفيف وسهل الحمل',
                'rating' => 5,
                'is_active' => true,
            ],
            
            // تعليقات على الألعاب المحمولة
            [
                'product_id' => $products->where('code', 'GAME-MOBILE-001')->first()->id ?? $products->first()->id,
                'user_id' => $users->first()->id,
                'comment' => 'لعبة ممتعة وتعمل بسلاسة على الهواتف',
                'rating' => 4,
                'is_active' => true,
            ],
            [
                'product_id' => $products->where('code', 'GAME-TABLET-001')->first()->id ?? $products->first()->id,
                'user_id' => $users->get(1)->id,
                'comment' => 'مناسبة للأطفال، ألوان جذابة وآمنة',
                'rating' => 5,
                'is_active' => false, // تعليق غير مفعل
            ],
            
            // تعليقات على القرطاسية
            [
                'product_id' => $products->where('code', 'STATIONERY-NOTE-001')->first()->id ?? $products->first()->id,
                'user_id' => $users->get(2)->id,
                'comment' => 'دفاتر عالية الجودة، الورق ناعم ولا يثقب الحبر',
                'rating' => 5,
                'is_active' => true,
            ],
            [
                'product_id' => $products->where('code', 'STATIONERY-PEN-001')->first()->id ?? $products->first()->id,
                'user_id' => $users->get(3)->id,
                'comment' => 'أقلام ممتازة، الكتابة سلسة وتدوم طويلاً',
                'rating' => 5,
                'is_active' => true,
            ],
            
            // تعليقات على ألعاب التركيب
            [
                'product_id' => $products->where('code', 'TOY-LEGO-001')->first()->id ?? $products->first()->id,
                'user_id' => $users->first()->id,
                'comment' => 'قطع تركيب عالية الجودة، آمنة للأطفال',
                'rating' => 4,
                'is_active' => true,
            ],
            [
                'product_id' => $products->where('code', 'TOY-PUZZLE-001')->first()->id ?? $products->first()->id,
                'user_id' => $users->get(1)->id,
                'comment' => 'ألعاب تركيب تعليمية، تنمي مهارات الأطفال',
                'rating' => 5,
                'is_active' => true,
            ],
            
            // تعليقات على ألعاب الفناء
            [
                'product_id' => $products->where('code', 'OUTDOOR-BALL-001')->first()->id ?? $products->first()->id,
                'user_id' => $users->get(2)->id,
                'comment' => 'كرة متينة، مناسبة للعب الخارجي',
                'rating' => 4,
                'is_active' => true,
            ],
            
            // تعليقات على القرطاسية المدرسية
            [
                'product_id' => $products->where('code', 'SCHOOL-BAG-001')->first()->id ?? $products->first()->id,
                'user_id' => $users->get(3)->id,
                'comment' => 'حقيبة مدرسية متينة وتتحمل الأوزان',
                'rating' => 5,
                'is_active' => true,
            ],
            [
                'product_id' => $products->where('code', 'SCHOOL-KIT-001')->first()->id ?? $products->first()->id,
                'user_id' => $users->first()->id,
                'comment' => 'علبة قرطاسية متكاملة، تحتوي على كل ما يحتاجه الطالب',
                'rating' => 5,
                'is_active' => true,
            ],
            
            // تعليقات على ألعاب التعلم
            [
                'product_id' => $products->where('code', 'EDU-GAME-001')->first()->id ?? $products->first()->id,
                'user_id' => $users->get(1)->id,
                'comment' => 'ألعاب تعليمية رائعة، تجمع بين المتعة والتعلم',
                'rating' => 5,
                'is_active' => true,
            ],
            
            // تعليقات على القرطاسية المكتبية
            [
                'product_id' => $products->where('code', 'OFFICE-SUPPLY-001')->first()->id ?? $products->first()->id,
                'user_id' => $users->get(2)->id,
                'comment' => 'مستلزمات مكتبية عالية الجودة، مناسبة للاستخدام اليومي',
                'rating' => 4,
                'is_active' => true,
            ],
            
            // تعليقات على الألعاب الجماعية
            [
                'product_id' => $products->where('code', 'GROUP-GAME-001')->first()->id ?? $products->first()->id,
                'user_id' => $users->get(3)->id,
                'comment' => 'لعبة جماعية ممتعة، تناسب الحفلات والتجمعات العائلية',
                'rating' => 5,
                'is_active' => true,
            ],
            
            // تعليقات على الألعاب الإبداعية
            [
                'product_id' => $products->where('code', 'CREATIVE-ART-001')->first()->id ?? $products->first()->id,
                'user_id' => $users->first()->id,
                'comment' => 'أدوات رسم وإبداع عالية الجودة، تنمي موهبة الرسم عند الأطفال',
                'rating' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($comments as $comment) {
            // تأكد من وجود المنتج
            if (isset($comment['product_id']) && $comment['product_id']) {
                ProductComments::create($comment);
            }
        }

        $this->command->info('تم إنشاء ' . count($comments) . ' تعليق بنجاح!');
    }
}