<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'name' => 'Cơm',
                'slug' => 'com',
                'description' => 'Các món cơm Việt Nam nóng hổi, đậm đà hương vị truyền thống.',
                'image' => 'images/categories/com.jpg',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Phở',
                'slug' => 'pho',
                'description' => 'Phở bò, phở gà nước dùng ninh xương thanh ngọt chuẩn vị.',
                'image' => 'images/categories/pho.jpg',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Bún',
                'slug' => 'bun',
                'description' => 'Bún bò Huế, bún chả, bún thịt nướng tươi ngon mỗi ngày.',
                'image' => 'images/categories/bun.jpg',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Đồ ăn nhanh',
                'slug' => 'do-an-nhanh',
                'description' => 'Bánh mì giòn rụm, gà rán, khoai tây chiên tiện lợi nhanh chóng.',
                'image' => 'images/categories/do-an-nhanh.jpg',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Đồ uống',
                'slug' => 'do-uong',
                'description' => 'Trà trái cây, cà phê sữa đá, trà sữa và nước ép tươi mát.',
                'image' => 'images/categories/do-uong.jpg',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
