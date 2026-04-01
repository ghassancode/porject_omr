<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;

class CartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // تنظيف الجداول
        CartItem::truncate();
        Cart::truncate();

        // الحصول على العملاء (المستخدمين العاديين)
        $customers = User::where('role', 'user')->take(5)->get();
        $products = Product::where('is_available', true)->get();

        foreach ($customers as $customer) {
            // إنشاء سلة نشطة لكل عميل
            $cart = Cart::create([
                'user_id' => $customer->id,
                'status' => 'active',
            ]);

            // إضافة 2-5 منتجات عشوائية لكل سلة
            $numItems = rand(2, 5);
            $selectedProducts = $products->random($numItems);

            foreach ($selectedProducts as $product) {
                // تحديد نوع الوحدة (مفرق أو جملة)
                $unitType = rand(0, 1) ? 'retail' : 'wholesale';
                
                // تحديد الكمية
                if ($unitType === 'wholesale') {
                    $quantity = rand(1, 3); // عدد وحدات التعبئة
                } else {
                    $quantity = rand(1, 10); // عدد قطع
                }
                
                // تحديد السعر بناءً على نوع الوحدة
                $price = $unitType === 'wholesale' ? $product->price_b : $product->price_c;

                // إنشاء عنصر السلة
                CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_type' => $unitType,
                    'price_per_unit' => $price,
                    'total_price' => $quantity * $price,
                    'options' => null,
                ]);
            }

            $this->command->info("✅ تم إنشاء سلة للمستخدم: {$customer->name} تحتوي على {$numItems} منتجات");
        }

        // إنشاء بعض السلات المهجورة
        for ($i = 0; $i < 3; $i++) {
            $customer = $customers->random();
            
            $cart = Cart::create([
                'user_id' => $customer->id,
                'status' => 'abandoned',
            ]);

            $this->command->info("✅ تم إنشاء سلة مهجورة للمستخدم: {$customer->name}");
        }

        $this->command->info('✅ تم إنشاء 8 سلات تسوق بنجاح!');
    }
}