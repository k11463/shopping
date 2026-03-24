<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = \App\Models\User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => '測試賣家',
                'password' => bcrypt('password'),
            ]
        );
        
        $category = \App\Models\Category::create(['name' => '精選家電']);

        $titles = [
            'iPhone 17 首選 3年保固', 'PX 大通 165W 氮化鎵', 'MagSafe 超薄磁吸行動電源', 
            'ReFa 專業美髮吹風機', '高音質有線入耳式耳機', '耳機轉接器 聽歌充電', 
            '初音未來 粘土人 570', '自動指紋鎖 家用防盜門', '日本代購 負離子吹風機', '100W 快充傳輸線'
        ];

        foreach ($titles as $title) {
            \App\Models\Product::create([
                'user_id' => $user->id,
                'category_id' => $category->id,
                'title' => $title,
                'description' => '這是商品描述',
                'price' => rand(199, 15000),
            ]);
        }
    }
}
