<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Food;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FoodSeeder extends Seeder
{
    public function run()
    {
        $categories = Category::pluck('id', 'slug');

        $foods = [
            // Cơm
            [
                'category_slug' => 'com',
                'name' => 'Cơm Tấm Sườn Bì Chả',
                'description' => 'Cơm tấm hạt tơi ăn kèm sườn cốt lết nướng than hoa, bì giòn, chả trứng hấp và nước mắm chua ngọt.',
                'price' => 55000,
                'sale_price' => 49000,
                'prep_time_minutes' => 15,
                'calories' => 680,
                'is_featured' => true,
                'sold_count' => 320,
                'sort_order' => 1,
            ],
            [
                'category_slug' => 'com',
                'name' => 'Cơm Gà Xối Mỡ',
                'description' => 'Đùi gà góc tư chiên da giòn rụm, cơm chiên gấc vàng ươm cùng dưa leo, cà chua và nước tương tỏi ớt.',
                'price' => 52000,
                'sale_price' => null,
                'prep_time_minutes' => 15,
                'calories' => 640,
                'is_featured' => true,
                'sold_count' => 245,
                'sort_order' => 2,
            ],
            [
                'category_slug' => 'com',
                'name' => 'Cơm Bò Lúc Lắc',
                'description' => 'Thịt bò thăn xào lửa lớn với ớt chuông, hành tây thơm lừng, dùng kèm cơm trắng hoặc cơm chiên tỏi.',
                'price' => 68000,
                'sale_price' => 62000,
                'prep_time_minutes' => 18,
                'calories' => 710,
                'is_featured' => false,
                'sold_count' => 150,
                'sort_order' => 3,
            ],
            [
                'category_slug' => 'com',
                'name' => 'Cơm Chiên Dương Châu',
                'description' => 'Cơm chiên tơi hạt cùng lạp xưởng, tôm tươi, chả lụa, trứng gà, đậu Hà Lan và cà rốt thái hạt lựu.',
                'price' => 48000,
                'sale_price' => null,
                'prep_time_minutes' => 12,
                'calories' => 590,
                'is_featured' => false,
                'sold_count' => 180,
                'sort_order' => 4,
            ],

            // Phở
            [
                'category_slug' => 'pho',
                'name' => 'Phở Bò Tái Nạm',
                'description' => 'Nước dùng ninh từ xương ống bò 12 tiếng kết hợp thảo mộc, thịt bò tái mềm và nạm gầu béo thơm.',
                'price' => 60000,
                'sale_price' => 55000,
                'prep_time_minutes' => 12,
                'calories' => 520,
                'is_featured' => true,
                'sold_count' => 410,
                'sort_order' => 1,
            ],
            [
                'category_slug' => 'pho',
                'name' => 'Phở Bò Đặc Biệt',
                'description' => 'Tô đầy đủ tái, nạm, gân, gầu, bò viên thủ công kèm hành tây, rau thơm và tương đen truyền thống.',
                'price' => 75000,
                'sale_price' => null,
                'prep_time_minutes' => 12,
                'calories' => 650,
                'is_featured' => true,
                'sold_count' => 290,
                'sort_order' => 2,
            ],
            [
                'category_slug' => 'pho',
                'name' => 'Phở Gà Ta Lá Chanh',
                'description' => 'Thịt gà ta luộc da giòn chắc thịt, nước dùng trong ngọt thanh thoang thoảng mùi lá chanh thái chỉ.',
                'price' => 58000,
                'sale_price' => null,
                'prep_time_minutes' => 12,
                'calories' => 480,
                'is_featured' => false,
                'sold_count' => 175,
                'sort_order' => 3,
            ],
            [
                'category_slug' => 'pho',
                'name' => 'Phở Cuốn Hà Nội',
                'description' => 'Bánh phở tươi cuộn thịt bò xào thơm, xà lách và rau mùi, chấm nước mắm chua ngọt đu đủ xanh.',
                'price' => 50000,
                'sale_price' => 45000,
                'prep_time_minutes' => 10,
                'calories' => 390,
                'is_featured' => false,
                'sold_count' => 130,
                'sort_order' => 4,
            ],

            // Bún
            [
                'category_slug' => 'bun',
                'name' => 'Bún Bò Huế Đặc Biệt',
                'description' => 'Nước dùng sả ruốc Huế đậm đà, giò heo hầm mềm, nạm bò, chả cua và huyết ăn kèm rau sống.',
                'price' => 65000,
                'sale_price' => 59000,
                'prep_time_minutes' => 14,
                'calories' => 610,
                'is_featured' => true,
                'sold_count' => 360,
                'sort_order' => 1,
            ],
            [
                'category_slug' => 'bun',
                'name' => 'Bún Chả Hà Nội',
                'description' => 'Chả viên và thịt ba chỉ nướng than thơm lừng, ngập trong bát nước chấm ấm cùng su hào cà rốt.',
                'price' => 58000,
                'sale_price' => null,
                'prep_time_minutes' => 15,
                'calories' => 560,
                'is_featured' => true,
                'sold_count' => 270,
                'sort_order' => 2,
            ],
            [
                'category_slug' => 'bun',
                'name' => 'Bún Thịt Nướng Chả Giò',
                'description' => 'Bún tươi ăn cùng thịt heo nướng mật ong, chả giò chiên giòn rụm, đậu phộng rang và mỡ hành.',
                'price' => 52000,
                'sale_price' => null,
                'prep_time_minutes' => 12,
                'calories' => 540,
                'is_featured' => false,
                'sold_count' => 210,
                'sort_order' => 3,
            ],
            [
                'category_slug' => 'bun',
                'name' => 'Bún Riêu Cua Đồng',
                'description' => 'Riêu cua đồng béo ngậy, đậu hũ chiên vàng, chả lụa, cà chua chưng thanh mát kèm mắm tôm.',
                'price' => 50000,
                'sale_price' => null,
                'prep_time_minutes' => 12,
                'calories' => 490,
                'is_featured' => false,
                'sold_count' => 145,
                'sort_order' => 4,
            ],

            // Đồ ăn nhanh
            [
                'category_slug' => 'do-an-nhanh',
                'name' => 'Bánh Mì Thịt Nướng',
                'description' => 'Bánh mì vỏ giòn kẹp thịt nướng ướp sả mật ong, pate gan béo, đồ chua và rau ngò.',
                'price' => 30000,
                'sale_price' => 27000,
                'prep_time_minutes' => 8,
                'calories' => 430,
                'is_featured' => true,
                'sold_count' => 480,
                'sort_order' => 1,
            ],
            [
                'category_slug' => 'do-an-nhanh',
                'name' => 'Bánh Mì Pate Trứng Ốp La',
                'description' => 'Ổ bánh mì nóng giòn với 2 trứng ốp la lòng đào, pate nhà làm, dưa leo và xì dầu ớt.',
                'price' => 25000,
                'sale_price' => null,
                'prep_time_minutes' => 7,
                'calories' => 380,
                'is_featured' => false,
                'sold_count' => 260,
                'sort_order' => 2,
            ],
            [
                'category_slug' => 'do-an-nhanh',
                'name' => 'Gà Rán Giòn Cay (2 Miếng)',
                'description' => '2 miếng gà rán lớp vỏ giòn tan tẩm gia vị cay nhẹ kiểu Hàn, kèm tương ớt và tương cà.',
                'price' => 65000,
                'sale_price' => 58000,
                'prep_time_minutes' => 15,
                'calories' => 620,
                'is_featured' => true,
                'sold_count' => 230,
                'sort_order' => 3,
            ],
            [
                'category_slug' => 'do-an-nhanh',
                'name' => 'Khoai Tây Chiên Lắc Phô Mai',
                'description' => 'Khoai tây chiên vàng giòn bên ngoài, mềm bên trong, phủ bột phô mai mặn ngọt hấp dẫn.',
                'price' => 35000,
                'sale_price' => null,
                'prep_time_minutes' => 8,
                'calories' => 340,
                'is_featured' => false,
                'sold_count' => 195,
                'sort_order' => 4,
            ],

            // Đồ uống
            [
                'category_slug' => 'do-uong',
                'name' => 'Trà Đào Cam Sả',
                'description' => 'Trà đen ủ lạnh thanh mát kết hợp đào ngâm giòn ngọt, cam vàng tươi và hương sả dịu nhẹ.',
                'price' => 35000,
                'sale_price' => 29000,
                'prep_time_minutes' => 5,
                'calories' => 140,
                'is_featured' => true,
                'sold_count' => 510,
                'sort_order' => 1,
            ],
            [
                'category_slug' => 'do-uong',
                'name' => 'Cà Phê Sữa Đá Sài Gòn',
                'description' => 'Cà phê phin rang xay đậm vị pha cùng sữa đặc ngọt béo, chuẩn gu cà phê đường phố.',
                'price' => 29000,
                'sale_price' => null,
                'prep_time_minutes' => 5,
                'calories' => 160,
                'is_featured' => true,
                'sold_count' => 440,
                'sort_order' => 2,
            ],
            [
                'category_slug' => 'do-uong',
                'name' => 'Trà Sữa Trân Châu Đường Đen',
                'description' => 'Hồng trà sữa béo dịu hòa quyện trân châu nấu đường đen dẻo mềm thơm lừng.',
                'price' => 39000,
                'sale_price' => 35000,
                'prep_time_minutes' => 6,
                'calories' => 280,
                'is_featured' => false,
                'sold_count' => 310,
                'sort_order' => 3,
            ],
            [
                'category_slug' => 'do-uong',
                'name' => 'Nước Ép Cam Tươi',
                'description' => 'Cam sành tươi vắt nguyên chất 100%, bổ sung vitamin C giải nhiệt tức thì.',
                'price' => 32000,
                'sale_price' => null,
                'prep_time_minutes' => 5,
                'calories' => 110,
                'is_featured' => false,
                'sold_count' => 170,
                'sort_order' => 4,
            ],
        ];

        foreach ($foods as $item) {
            $slug = Str::slug($item['name']);
            $categoryId = $categories[$item['category_slug']] ?? null;
            if (!$categoryId) {
                continue;
            }

            Food::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $categoryId,
                    'name' => $item['name'],
                    'slug' => $slug,
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'sale_price' => $item['sale_price'],
                    'image' => "images/foods/{$slug}.jpg",
                    'prep_time_minutes' => $item['prep_time_minutes'],
                    'calories' => $item['calories'],
                    'options' => $this->defaultOptionsForCategory($item['category_slug']),
                    'is_featured' => $item['is_featured'],
                    'is_available' => true,
                    'sold_count' => $item['sold_count'],
                    'sort_order' => $item['sort_order'],
                ]
            );
        }
    }

    private function defaultOptionsForCategory(string $categorySlug): array
    {
        return match ($categorySlug) {
            'com' => [
                'sizes' => [
                    ['name' => 'Phần vừa', 'price' => 0],
                    ['name' => 'Phần lớn (+cơm & thịt)', 'price' => 12000],
                ],
                'toppings' => [
                    ['name' => 'Trứng ốp la', 'price' => 8000],
                    ['name' => 'Chả trứng hấp', 'price' => 10000],
                    ['name' => 'Canh rong biển', 'price' => 7000],
                ],
            ],
            'pho', 'bun' => [
                'sizes' => [
                    ['name' => 'Tô thường', 'price' => 0],
                    ['name' => 'Tô lớn', 'price' => 10000],
                    ['name' => 'Tô đặc biệt', 'price' => 18000],
                ],
                'toppings' => [
                    ['name' => 'Thêm thịt / chả', 'price' => 15000],
                    ['name' => 'Trứng chần', 'price' => 6000],
                    ['name' => 'Quẩy giòn (2 cái)', 'price' => 8000],
                ],
            ],
            'do-an-nhanh' => [
                'sizes' => [
                    ['name' => 'Phần tiêu chuẩn', 'price' => 0],
                    ['name' => 'Combo (+nước ngọt)', 'price' => 15000],
                ],
                'toppings' => [
                    ['name' => 'Thêm phô mai', 'price' => 8000],
                    ['name' => 'Thêm trứng / pate', 'price' => 7000],
                ],
            ],
            'do-uong' => [
                'sizes' => [
                    ['name' => 'Size M (500ml)', 'price' => 0],
                    ['name' => 'Size L (700ml)', 'price' => 8000],
                ],
                'toppings' => [
                    ['name' => 'Trân châu đường đen', 'price' => 7000],
                    ['name' => 'Thạch trái cây', 'price' => 6000],
                    ['name' => 'Ít đường / Ít đá', 'price' => 0],
                ],
            ],
            default => [],
        };
    }
}
