<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Section;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * دالة لحساب الأسعار
     */
    private function calculatePrices($priceB, $hasOffer = false)
    {
        $priceB = min((float) $priceB, 10);
        $priceC = $priceB + 2;
        
        // إذا كان هناك عرض، الجملة أقل بـ 1 والمفرق أقل بـ 0.5
        if ($hasOffer) {
            return [
                'price_b' => $priceB,
                'price_c' => $priceC,
                'price_offer_b' => max($priceB - 1, 1),
                'price_offer_c' => max($priceC - 0.5, 1.5),
            ];
        }
        
        return [
            'price_b' => $priceB,
            'price_c' => $priceC,
            'price_offer_b' => null,
            'price_offer_c' => null,
        ];
    }

    /**
     * دالة لإضافة منتج
     */
    private function addProduct($name, $description, $code, $sectionId, $priceB, $hasOffer = false, $priority = 1, $packageUnit = 'قطعة', $packageQty = 1)
    {
        $prices = $this->calculatePrices($priceB, $hasOffer);
        
        return [
            'name' => $name,
            'description' => $description,
            'code' => $code,
            'height' => 20,
            'width' => 15,
            'price_b' => $prices['price_b'],
            'price_c' => $prices['price_c'],
            'price_offer_b' => $prices['price_offer_b'],
            'price_offer_c' => $prices['price_offer_c'],
            'package_unit' => $packageUnit,
            'package_quantity' => $packageQty,
            'comments_enabled' => true,
            'is_active' => true,
            'is_show' => true,
            'section_id' => $sectionId,
            'display_priority' => $priority,
        ];
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [];

        // منتجات الألعاب الإلكترونية
        $electronicGames = Section::where('slug', 'electronic-games')->first();
        if ($electronicGames) {
            $products[] = $this->addProduct(
                'بلايستيشن 5',
                'جهاز ألعاب بلايستيشن 5 مع وحدة تحكم وكرتونة أصلية',
                'GAME-PS5-001',
                $electronicGames->id,
                5, // price_b = 5
                false,
                1,
                'جهاز'
            );
            
            $products[] = $this->addProduct(
                'إكس بوكس سيريز إكس',
                'جهاز ألعاب إكس بوكس مع وحدة تحكم وكرتونة أصلية',
                'GAME-XBOX-X',
                $electronicGames->id,
                9,
                true, // has offer
                2,
                'جهاز'
            );
            
            $products[] = $this->addProduct(
                'نينتندو سويتش',
                'جهاز ألعاب نينتندو سويتش محمول مع شاشة 7 بوصة',
                'GAME-NINTENDO',
                $electronicGames->id,
                7,
                false,
                3,
                'جهاز'
            );
        }

        // منتجات الألعاب المحمولة
        $mobileGames = Section::where('slug', 'mobile-games')->first();
        if ($mobileGames) {
            $products[] = $this->addProduct(
                'لعبة سيارات محمولة',
                'لعبة سيارات تحكم عن بعد مع بطارية قابلة للشحن',
                'GAME-MOBILE-001',
                $mobileGames->id,
                4,
                false,
                1,
                'لعبة'
            );
            
            $products[] = $this->addProduct(
                'تابلت تعليمي للأطفال',
                'تابلت تعليمي للأطفال مع 50 لعبة تعليمية',
                'GAME-TABLET-001',
                $mobileGames->id,
                6.5,
                true, // has offer
                2,
                'جهاز'
            );
        }

        // منتجات القرطاسية
        $stationery = Section::where('slug', 'stationery')->first();
        if ($stationery) {
            $products[] = $this->addProduct(
                'دفاتر رسم A4',
                'دفاتر رسم ورق A4 عالي الجودة، 100 ورقة',
                'STATIONERY-NOTE-001',
                $stationery->id,
                3.5,
                false,
                1,
                'دفتر'
            );
            
            $products[] = $this->addProduct(
                'أقلام حبر جاف مجموعة',
                'مجموعة أقلام حبر جاف 12 لون مع إضافات',
                'STATIONERY-PEN-001',
                $stationery->id,
                8,
                true, // has offer
                2,
                'مجموعة',
                12
            );
            
            $products[] = $this->addProduct(
                'علبة أقلام ملونة',
                'علبة أقلام تلوين خشبية 24 لون',
                'STATIONERY-COLOR-001',
                $stationery->id,
                4.5,
                false,
                3,
                'علبة'
            );
        }

        // منتجات ألعاب التركيب
        $buildingToys = Section::where('slug', 'building-toys')->first();
        if ($buildingToys) {
            $products[] = $this->addProduct(
                'مكعبات ليغو تعليمية',
                'مجموعة مكعبات ليغو تعليمية 500 قطعة',
                'TOY-LEGO-001',
                $buildingToys->id,
                8,
                false,
                1,
                'مجموعة'
            );
            
            $products[] = $this->addProduct(
                'أحجية تركيب 1000 قطعة',
                'أحجية تركيب صورة 1000 قطعة',
                'TOY-PUZZLE-001',
                $buildingToys->id,
                5,
                true, // has offer
                2,
                'لعبة'
            );
        }

        // منتجات القرطاسية المدرسية
        $schoolStationery = Section::where('slug', 'school-stationery')->first();
        if ($schoolStationery) {
            $products[] = $this->addProduct(
                'حقيبة مدرسية للطلاب',
                'حقيبة مدرسية قماشية متعددة الجيوب',
                'SCHOOL-BAG-001',
                $schoolStationery->id,
                6,
                false,
                1,
                'حقيبة'
            );
            
            $products[] = $this->addProduct(
                'علبة قرطاسية مدرسية متكاملة',
                'علبة قرطاسية تحتوي على 30 قطعة مدرسية',
                'SCHOOL-KIT-001',
                $schoolStationery->id,
                4,
                true, // has offer
                2,
                'علبة'
            );
        }

        // منتجات الألعاب التعليمية
        $educationalToys = Section::where('slug', 'educational-toys')->first();
        if ($educationalToys) {
            $products[] = $this->addProduct(
                'لعبة تعليم الحروف العربية',
                'لعبة تفاعلية لتعليم الحروف العربية للأطفال',
                'EDU-GAME-001',
                $educationalToys->id,
                5.5,
                false,
                1,
                'لعبة'
            );
            
            $products[] = $this->addProduct(
                'مجموعة أدوات الرسم الفنية',
                'مجموعة متكاملة من أدوات الرسم الفنية',
                'CREATIVE-ART-001',
                $educationalToys->id,
                7.5,
                false,
                2,
                'مجموعة'
            );
        }

        // منتجات الألعاب الخارجية
        $outdoorToys = Section::where('slug', 'outdoor-toys')->first();
        if ($outdoorToys) {
            $products[] = $this->addProduct(
                'كرة قدم مقاس 5',
                'كرة قدم رسمية مقاس 5 للملاعب',
                'OUTDOOR-BALL-001',
                $outdoorToys->id,
                3,
                false,
                1,
                'كرة'
            );
            
            $products[] = $this->addProduct(
                'مجموعة ألعاب تنس طاولة',
                'مجموعة كاملة لألعاب تنس الطاولة',
                'OUTDOOR-TABLE-001',
                $outdoorToys->id,
                6,
                false,
                2,
                'مجموعة'
            );
        }

        // منتجات القرطاسية المكتبية
        $officeStationery = Section::where('slug', 'office-stationery')->first();
        if ($officeStationery) {
            $products[] = $this->addProduct(
                'طابعة مكتبية ليزر',
                'طابعة ليزر مكتبية عالية الجودة',
                'OFFICE-PRINT-001',
                $officeStationery->id,
                10,
                false,
                1,
                'جهاز'
            );
            
            $products[] = $this->addProduct(
                'مجموعة مستلزمات مكتبية',
                'مجموعة متكاملة من المستلزمات المكتبية',
                'OFFICE-SUPPLY-001',
                $officeStationery->id,
                5,
                false,
                2,
                'مجموعة'
            );
        }

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['code' => $product['code']],
                $product
            );
        }

        $this->command->info('تم إنشاء ' . count($products) . ' منتج بنجاح!');
    }
}
