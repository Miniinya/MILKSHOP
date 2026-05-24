<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\NutritionRoadmap;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MilkShopSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@sellmilk.local'],
            [
                'name' => 'Admin SellMilk',
                'password' => Hash::make('12345678'),
                'role' => 'admin',
                'loyalty_points' => 0,
            ]
        );

        $user = User::updateOrCreate(
            ['email' => 'user@sellmilk.local'],
            [
                'name' => 'User SellMilk',
                'password' => Hash::make('12345678'),
                'role' => 'user',
                'loyalty_points' => 450,
            ]
        );

        $brands = collect([
            [
                'key' => 'vinamilk',
                'name' => 'Vinamilk',
                'description' => 'Thuong hieu sua pho bien tai Viet Nam.',
            ],
            [
                'key' => 'nutifood',
                'name' => 'NutiFood',
                'description' => 'San pham dinh duong cho me va be, nguoi lon tuoi.',
            ],
            [
                'key' => 'abbott',
                'name' => 'Abbott',
                'description' => 'Dong sua cong thuc va dinh duong cao cap.',
            ],
            [
                'key' => 'yakult',
                'name' => 'Yakult',
                'description' => 'Do uong len men song ho tro tieu hoa.',
            ],
        ])->mapWithKeys(function (array $payload) {
            $brand = Brand::updateOrCreate(
                ['slug' => Str::slug($payload['name'])],
                [
                    'name' => $payload['name'],
                    'description' => $payload['description'],
                    'is_active' => true,
                ]
            );

            return [$payload['key'] => $brand];
        });

        $tags = collect([
            ['key' => 'age_0_12', 'name' => '0-12 thang', 'type' => 'age'],
            ['key' => 'age_1_3', 'name' => '1-3 tuoi', 'type' => 'age'],
            ['key' => 'age_4_10', 'name' => '4-10 tuoi', 'type' => 'age'],
            ['key' => 'age_adult', 'name' => 'Nguoi truong thanh', 'type' => 'age'],
            ['key' => 'need_digestion', 'name' => 'Ho tro tieu hoa', 'type' => 'need'],
            ['key' => 'need_immunity', 'name' => 'Tang de khang', 'type' => 'need'],
            ['key' => 'need_weight_gain', 'name' => 'Tang can', 'type' => 'need'],
            ['key' => 'need_bone', 'name' => 'Xuong chac khoe', 'type' => 'need'],
            ['key' => 'form_powder', 'name' => 'Sua bot', 'type' => 'form'],
            ['key' => 'form_fresh', 'name' => 'Sua tuoi', 'type' => 'form'],
            ['key' => 'form_yogurt', 'name' => 'Sua chua uong', 'type' => 'form'],
        ])->mapWithKeys(function (array $payload) {
            $tag = Tag::updateOrCreate(
                ['slug' => Str::slug($payload['name']), 'type' => $payload['type']],
                [
                    'name' => $payload['name'],
                    'is_active' => true,
                ]
            );

            return [$payload['key'] => $tag];
        });

        $singleProducts = [
            [
                'sku' => 'MILK-S-001',
                'name' => 'Sua bot Grow Plus 900g',
                'description' => 'Sua bot ho tro tang can va tang de khang cho be.',
                'nutrition_info' => 'Nang luong cao, bo sung canxi, vitamin D3 va chat xo hoa tan.',
                'usage_guide' => 'Pha 5 muong bot voi 180ml nuoc am, dung 2-3 ly/ngay.',
                'contraindications' => 'Khong dung cho tre di ung dam sua bo.',
                'price' => 410000,
                'sale_price' => 379000,
                'stock' => 50,
                'brand_key' => 'nutifood',
                'tag_keys' => ['age_1_3', 'age_4_10', 'need_weight_gain', 'need_immunity', 'form_powder'],
            ],
            [
                'sku' => 'MILK-S-002',
                'name' => 'Sua tuoi tiệt trùng Vinamilk 1L',
                'description' => 'Sua tuoi bo sung canxi va vitamin D.',
                'nutrition_info' => 'Canxi, vitamin A, D va protein tu sua tuoi 100%.',
                'usage_guide' => 'Lac deu truoc khi dung, ngon hon khi uong lanh.',
                'contraindications' => 'Khong dung neu bi bat dung nap lactose nang.',
                'price' => 38000,
                'sale_price' => null,
                'stock' => 120,
                'brand_key' => 'vinamilk',
                'tag_keys' => ['age_4_10', 'age_adult', 'need_bone', 'form_fresh'],
            ],
            [
                'sku' => 'MILK-S-003',
                'name' => 'Sua Ensure Gold 850g',
                'description' => 'Danh cho nguoi lon can bo sung dinh duong.',
                'nutrition_info' => 'Nguon dam chat luong cao, HMB va vitamin khoang chat can bang.',
                'usage_guide' => 'Pha 6 muong bot voi 195ml nuoc am, 2 ly moi ngay.',
                'contraindications' => 'Khong dung cho tre em duoi 10 tuoi.',
                'price' => 980000,
                'sale_price' => 930000,
                'stock' => 32,
                'brand_key' => 'abbott',
                'tag_keys' => ['age_adult', 'need_bone', 'need_immunity', 'form_powder'],
            ],
            [
                'sku' => 'MILK-S-004',
                'name' => 'Sua chua uong men song Probi',
                'description' => 'Ho tro tieu hoa, dung hang ngay.',
                'nutrition_info' => 'Chua loi khuan co loi cho duong ruot, it beo.',
                'usage_guide' => 'Dung truc tiep 1-2 chai/ngay sau bua an.',
                'contraindications' => 'Bao quan lanh, khong dung khi san pham phong nap.',
                'price' => 9500,
                'sale_price' => null,
                'stock' => 500,
                'brand_key' => 'yakult',
                'tag_keys' => ['age_1_3', 'age_4_10', 'need_digestion', 'form_yogurt'],
            ],
        ];

        $createdSingles = [];
        foreach ($singleProducts as $payload) {
            $brand = $brands->get($payload['brand_key']);
            $tagIds = collect($payload['tag_keys'])
                ->map(fn (string $key) => $tags->get($key)?->id)
                ->filter()
                ->values()
                ->all();

            $productData = $payload;
            unset($productData['brand_key'], $productData['tag_keys']);

            $product = Product::updateOrCreate(
                ['sku' => $payload['sku']],
                array_merge($productData, [
                    'type' => 'single',
                    'is_active' => true,
                    'brand_id' => $brand?->id,
                ])
            );

            $product->tags()->sync($tagIds);
            $createdSingles[] = $product;
        }

        $combo = Product::updateOrCreate(
            ['sku' => 'MILK-C-001'],
            [
                'name' => 'Combo tang de khang gia dinh',
                'description' => 'Combo tiet kiem cho gia dinh gom sua tuoi + sua chua uong.',
                'nutrition_info' => 'Ket hop bo sung canxi, probiotic va nang luong hang ngay.',
                'usage_guide' => 'Uong sua tuoi buoi sang, bo sung sua chua uong sau bua an.',
                'contraindications' => 'Kiem tra thong tin di ung tren tung san pham thanh phan.',
                'price' => 220000,
                'sale_price' => 199000,
                'stock' => 35,
                'type' => 'combo',
                'is_active' => true,
                'brand_id' => $brands->get('vinamilk')?->id,
            ]
        );
        $combo->tags()->sync(
            collect(['age_1_3', 'age_4_10', 'need_immunity'])
                ->map(fn (string $key) => $tags->get($key)?->id)
                ->filter()
                ->values()
                ->all()
        );

        $combo->comboItems()->delete();
        if (isset($createdSingles[1])) {
            $combo->comboItems()->create([
                'item_product_id' => $createdSingles[1]->id,
                'quantity' => 4,
            ]);
        }
        if (isset($createdSingles[3])) {
            $combo->comboItems()->create([
                'item_product_id' => $createdSingles[3]->id,
                'quantity' => 12,
            ]);
        }

        $roadmaps = [
            [
                'title' => 'Lo trinh tang de khang cho be 1-3 tuoi',
                'slug' => 'lo-trinh-tang-de-khang-1-3-tuoi',
                'summary' => 'Lo trinh 4 buoc ket hop sua bot, sua tuoi va probiotic.',
                'steps' => [
                    [
                        'title' => 'Buoc 1: Khoi dong bua sang',
                        'description' => 'Dung 1 ly sua bot de bo sung nang luong dau ngay.',
                        'product_id' => $createdSingles[0]->id ?? null,
                    ],
                    [
                        'title' => 'Buoc 2: Tang cuong canxi',
                        'description' => 'Bo sung sua tuoi sau bua trua de ho tro phat trien xuong.',
                        'product_id' => $createdSingles[1]->id ?? null,
                    ],
                    [
                        'title' => 'Buoc 3: Ho tro tieu hoa',
                        'description' => 'Dung sua chua uong sau bua toi.',
                        'product_id' => $createdSingles[3]->id ?? null,
                    ],
                ],
            ],
            [
                'title' => 'Lo trinh dinh duong cho nguoi lon',
                'slug' => 'lo-trinh-dinh-duong-nguoi-lon',
                'summary' => 'Duy tri the luc va suc khoe xuong khop cho nguoi truong thanh.',
                'steps' => [
                    [
                        'title' => 'Buoc 1: Bo sung sua bot nguoi lon',
                        'description' => 'Pha 2 ly/ngay de can bang dinh duong.',
                        'product_id' => $createdSingles[2]->id ?? null,
                    ],
                    [
                        'title' => 'Buoc 2: Duy tri de khang',
                        'description' => 'Ket hop 2-3 bua phu va bo sung nuoc day du.',
                        'product_id' => null,
                    ],
                ],
            ],
        ];

        foreach ($roadmaps as $roadmapData) {
            $roadmap = NutritionRoadmap::updateOrCreate(
                ['slug' => $roadmapData['slug']],
                [
                    'title' => $roadmapData['title'],
                    'summary' => $roadmapData['summary'],
                    'is_active' => true,
                ]
            );

            $roadmap->steps()->delete();
            foreach ($roadmapData['steps'] as $index => $step) {
                $roadmap->steps()->create([
                    'step_order' => $index + 1,
                    'title' => $step['title'],
                    'description' => $step['description'],
                    'product_id' => $step['product_id'],
                ]);
            }
        }

        $firstRoadmapId = NutritionRoadmap::where('slug', 'lo-trinh-tang-de-khang-1-3-tuoi')->value('id');
        if ($firstRoadmapId) {
            $user->favoriteRoadmaps()->syncWithoutDetaching([$firstRoadmapId]);
        }

        if (isset($createdSingles[0])) {
            $orderCode = 'SMK-DEMO-' . $user->id . '-' . $createdSingles[0]->id;

            $order = Order::updateOrCreate(
                ['order_code' => $orderCode],
                [
                    'user_id' => $user->id,
                    'status' => 'completed',
                    'payment_method' => 'cod',
                    'payment_status' => 'paid',
                    'subtotal' => (int) $createdSingles[0]->effective_price,
                    'shipping_fee' => 0,
                    'points_used' => 0,
                    'points_discount' => 0,
                    'points_earned' => 37,
                    'total' => (int) $createdSingles[0]->effective_price,
                    'customer_name' => $user->name,
                    'customer_phone' => '0900000000',
                    'customer_email' => $user->email,
                    'customer_address' => 'Ha Noi',
                    'note' => 'Don hang mau de test danh gia.',
                    'paid_at' => now()->subDays(2),
                ]
            );

            OrderItem::updateOrCreate(
                [
                    'order_id' => $order->id,
                    'product_id' => $createdSingles[0]->id,
                ],
                [
                    'product_name' => $createdSingles[0]->name,
                    'unit_price' => (int) $createdSingles[0]->effective_price,
                    'quantity' => 1,
                    'line_total' => (int) $createdSingles[0]->effective_price,
                ]
            );

            Review::updateOrCreate(
                [
                    'product_id' => $createdSingles[0]->id,
                    'user_id' => $user->id,
                    'order_id' => $order->id,
                ],
                [
                    'rating' => 5,
                    'comment' => 'San pham de uong, gia on va giao hang nhanh.',
                    'status' => 'approved',
                ]
            );
        }

        $admin->update(['loyalty_points' => 0]);
    }
}
