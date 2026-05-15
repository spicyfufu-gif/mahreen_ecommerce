<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@mahreen.test'],
            [
                'name' => 'Mahreen Admin',
                'phone' => '081200001001',
                'role' => User::ROLE_ADMIN,
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );

        $customer = User::query()->updateOrCreate(
            ['email' => 'customer@mahreen.test'],
            [
                'name' => 'Mahreen Customer',
                'phone' => '081200001002',
                'role' => User::ROLE_CUSTOMER,
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );

        Address::query()->updateOrCreate(
            ['user_id' => $customer->id, 'is_default' => true],
            [
                'receiver_name' => 'Mahreen Customer',
                'phone' => '081200001002',
                'province' => 'DKI Jakarta',
                'city' => 'Jakarta Selatan',
                'district' => 'Kebayoran Baru',
                'postal_code' => '12120',
                'full_address' => 'Jl. Melati No. 18, Kebayoran Baru',
            ],
        );

        $categories = collect([
            ['name' => 'Heels', 'slug' => 'heels', 'description' => 'Sepatu heels feminin untuk acara spesial dan tampilan elegan.'],
            ['name' => 'Flats', 'slug' => 'flats', 'description' => 'Flat shoes nyaman untuk rutinitas harian yang tetap manis.'],
            ['name' => 'Sandals', 'slug' => 'sandals', 'description' => 'Sandal wanita ringan untuk gaya santai dan effortless.'],
            ['name' => 'Sneakers', 'slug' => 'sneakers', 'description' => 'Sneakers wanita untuk langkah aktif dan kasual modern.'],
            ['name' => 'Loafers', 'slug' => 'loafers', 'description' => 'Loafers rapi untuk office look dan smart casual.'],
        ])->mapWithKeys(function (array $category): array {
            $model = Category::query()->updateOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'image' => 'categories/'.$category['slug'].'.jpg',
                    'is_active' => true,
                ],
            );

            return [$category['slug'] => $model];
        });

        $products = [
            [
                'category' => 'heels',
                'name' => 'Mahreen Aurelia Block Heels',
                'slug' => 'mahreen-aurelia-block-heels',
                'short_description' => 'Block heels stabil dengan siluet lembut untuk acara formal.',
                'description' => 'Aurelia Block Heels dirancang dengan bantalan empuk, hak kokoh, dan finishing satin-look yang mudah dipadukan dengan dress maupun setelan kerja.',
                'price' => 549000,
                'discount_price' => 499000,
                'images' => ['products/aurelia-block-heels-1.jpg', 'products/aurelia-block-heels-2.jpg'],
                'is_featured' => true,
                'is_best_seller' => true,
                'is_new_arrival' => false,
                'variants' => [
                    ['size' => '36', 'color' => 'Nude', 'stock' => 12],
                    ['size' => '37', 'color' => 'Black', 'stock' => 18],
                    ['size' => '38', 'color' => 'Cream', 'stock' => 10],
                ],
            ],
            [
                'category' => 'flats',
                'name' => 'Mahreen Clara Ballet Flats',
                'slug' => 'mahreen-clara-ballet-flats',
                'short_description' => 'Ballet flats ringan dengan aksen pita minimal.',
                'description' => 'Clara Ballet Flats cocok untuk aktivitas sepanjang hari berkat outsole fleksibel dan upper lembut yang tidak kaku.',
                'price' => 329000,
                'discount_price' => null,
                'images' => ['products/clara-ballet-flats-1.jpg', 'products/clara-ballet-flats-2.jpg'],
                'is_featured' => false,
                'is_best_seller' => true,
                'is_new_arrival' => true,
                'variants' => [
                    ['size' => '36', 'color' => 'Black', 'stock' => 16],
                    ['size' => '37', 'color' => 'Rose Gold', 'stock' => 11],
                    ['size' => '39', 'color' => 'Ivory', 'stock' => 8],
                ],
            ],
            [
                'category' => 'sandals',
                'name' => 'Mahreen Sienna Strap Sandals',
                'slug' => 'mahreen-sienna-strap-sandals',
                'short_description' => 'Strap sandals santai dengan detail buckle elegan.',
                'description' => 'Sienna Strap Sandals memberi rasa ringan untuk jalan santai, liburan, atau daily outfit yang sederhana tapi tetap polished.',
                'price' => 279000,
                'discount_price' => 249000,
                'images' => ['products/sienna-strap-sandals-1.jpg', 'products/sienna-strap-sandals-2.jpg'],
                'is_featured' => true,
                'is_best_seller' => false,
                'is_new_arrival' => true,
                'variants' => [
                    ['size' => '36', 'color' => 'Tan', 'stock' => 20],
                    ['size' => '38', 'color' => 'White', 'stock' => 15],
                    ['size' => '40', 'color' => 'Black', 'stock' => 9],
                ],
            ],
            [
                'category' => 'sneakers',
                'name' => 'Mahreen Nova Knit Sneakers',
                'slug' => 'mahreen-nova-knit-sneakers',
                'short_description' => 'Sneakers knit breathable untuk aktivitas harian.',
                'description' => 'Nova Knit Sneakers memadukan upper rajut yang lentur, sol ringan, dan desain clean untuk gaya urban yang praktis.',
                'price' => 459000,
                'discount_price' => null,
                'images' => ['products/nova-knit-sneakers-1.jpg', 'products/nova-knit-sneakers-2.jpg'],
                'is_featured' => false,
                'is_best_seller' => true,
                'is_new_arrival' => false,
                'variants' => [
                    ['size' => '37', 'color' => 'White', 'stock' => 14],
                    ['size' => '38', 'color' => 'Grey', 'stock' => 13],
                    ['size' => '39', 'color' => 'Black', 'stock' => 17],
                ],
            ],
            [
                'category' => 'loafers',
                'name' => 'Mahreen Elise Penny Loafers',
                'slug' => 'mahreen-elise-penny-loafers',
                'short_description' => 'Penny loafers klasik untuk tampilan kerja yang rapi.',
                'description' => 'Elise Penny Loafers hadir dengan bentuk ramping, insole empuk, dan warna netral yang mudah masuk ke wardrobe office.',
                'price' => 429000,
                'discount_price' => 389000,
                'images' => ['products/elise-penny-loafers-1.jpg', 'products/elise-penny-loafers-2.jpg'],
                'is_featured' => true,
                'is_best_seller' => false,
                'is_new_arrival' => false,
                'variants' => [
                    ['size' => '36', 'color' => 'Black', 'stock' => 7],
                    ['size' => '38', 'color' => 'Brown', 'stock' => 12],
                    ['size' => '40', 'color' => 'Cream', 'stock' => 6],
                ],
            ],
            [
                'category' => 'heels',
                'name' => 'Mahreen Luna Kitten Heels',
                'slug' => 'mahreen-luna-kitten-heels',
                'short_description' => 'Kitten heels rendah untuk elegansi yang nyaman.',
                'description' => 'Luna Kitten Heels ideal untuk wedding guest, dinner, atau kerja karena tinggi haknya ramah dipakai lama.',
                'price' => 499000,
                'discount_price' => 459000,
                'images' => ['products/luna-kitten-heels-1.jpg', 'products/luna-kitten-heels-2.jpg'],
                'is_featured' => false,
                'is_best_seller' => true,
                'is_new_arrival' => true,
                'variants' => [
                    ['size' => '36', 'color' => 'Champagne', 'stock' => 10],
                    ['size' => '37', 'color' => 'Black', 'stock' => 12],
                    ['size' => '39', 'color' => 'Nude', 'stock' => 9],
                ],
            ],
            [
                'category' => 'flats',
                'name' => 'Mahreen Mira Pointed Flats',
                'slug' => 'mahreen-mira-pointed-flats',
                'short_description' => 'Pointed flats sleek untuk tampilan kasual rapi.',
                'description' => 'Mira Pointed Flats memberi efek kaki lebih jenjang dengan ujung pointed yang tetap nyaman untuk aktivitas harian.',
                'price' => 359000,
                'discount_price' => null,
                'images' => ['products/mira-pointed-flats-1.jpg', 'products/mira-pointed-flats-2.jpg'],
                'is_featured' => true,
                'is_best_seller' => false,
                'is_new_arrival' => true,
                'variants' => [
                    ['size' => '37', 'color' => 'Black', 'stock' => 21],
                    ['size' => '38', 'color' => 'Nude', 'stock' => 14],
                    ['size' => '40', 'color' => 'Maroon', 'stock' => 5],
                ],
            ],
            [
                'category' => 'sandals',
                'name' => 'Mahreen Raya Platform Sandals',
                'slug' => 'mahreen-raya-platform-sandals',
                'short_description' => 'Platform sandals nyaman dengan tinggi ekstra.',
                'description' => 'Raya Platform Sandals memakai sol tebal ringan dan strap lembut, pas untuk gaya weekend yang lebih standout.',
                'price' => 399000,
                'discount_price' => 349000,
                'images' => ['products/raya-platform-sandals-1.jpg', 'products/raya-platform-sandals-2.jpg'],
                'is_featured' => false,
                'is_best_seller' => false,
                'is_new_arrival' => true,
                'variants' => [
                    ['size' => '36', 'color' => 'Cream', 'stock' => 13],
                    ['size' => '38', 'color' => 'Tan', 'stock' => 16],
                    ['size' => '39', 'color' => 'Black', 'stock' => 8],
                ],
            ],
        ];

        foreach ($products as $productData) {
            $variants = $productData['variants'];
            $categorySlug = $productData['category'];
            unset($productData['variants']);
            unset($productData['category']);

            $product = Product::query()->updateOrCreate(
                ['slug' => $productData['slug']],
                [
                    ...$productData,
                    'category_id' => $categories[$categorySlug]->id,
                    'is_active' => true,
                ],
            );

            foreach ($variants as $variant) {
                ProductVariant::query()->updateOrCreate(
                    [
                        'sku' => 'MHR-'.$product->id.'-'.$variant['size'].'-'.strtoupper(str_replace(' ', '', $variant['color'])),
                    ],
                    [
                        'product_id' => $product->id,
                        'size' => $variant['size'],
                        'color' => $variant['color'],
                        'stock' => $variant['stock'],
                    ],
                );
            }
        }

        Coupon::query()->updateOrCreate(
            ['code' => 'MAHREEN10'],
            [
                'type' => Coupon::TYPE_PERCENTAGE,
                'value' => 10,
                'minimum_purchase' => 300000,
                'max_discount' => 75000,
                'expired_at' => now()->addMonths(3),
                'is_active' => true,
            ],
        );

        $banners = [
            [
                'title' => 'Step Into Your Soft Elegance',
                'subtitle' => 'Koleksi footwear wanita Mahreen untuk hari kerja, acara spesial, dan akhir pekan.',
                'image' => 'banners/home-soft-elegance.jpg',
                'cta_text' => 'Shop Collection',
                'cta_link' => '/products',
            ],
            [
                'title' => 'New Arrival Footwear',
                'subtitle' => 'Temukan heels, flats, dan sandals terbaru dengan kenyamanan sepanjang hari.',
                'image' => 'banners/home-new-arrival.jpg',
                'cta_text' => 'Explore New Arrivals',
                'cta_link' => '/products?filter=new-arrival',
            ],
        ];

        foreach ($banners as $banner) {
            Banner::query()->updateOrCreate(
                ['image' => $banner['image']],
                [
                    ...$banner,
                    'is_active' => true,
                ],
            );
        }
    }
}
