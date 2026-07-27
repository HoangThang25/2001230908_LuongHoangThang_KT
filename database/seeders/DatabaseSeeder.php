<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Tạo tài khoản Admin (Yêu cầu bắt buộc của đề)
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Quản trị viên',
                'password' => Hash::make('admin123') // Mã hóa mật khẩu an toàn
            ]
        );

        // 2. Tạo 3 danh mục sản phẩm mẫu
        $cat1 = Category::create(['name' => 'Điện thoại thông minh', 'slug' => 'dien-thoai-thong-minh']);
        $cat2 = Category::create(['name' => 'Laptop & Máy tính', 'slug' => 'laptop-may-tinh']);
        $cat3 = Category::create(['name' => 'Thiết bị văn phòng', 'slug' => 'thiet-bi-van-phong']);

        // 3. Tạo 3 sản phẩm đầu tiên (Code cũ của bạn)
        Product::create([
            'category_id' => $cat1->id,
            'name' => 'iPhone 15 Pro Max 256GB',
            'price' => 29990000,
            'description' => 'Điện thoại flagship mới nhất của Apple với khung Titan siêu nhẹ.',
            'status' => 'published',
        ]);

        Product::create([
            'category_id' => $cat2->id,
            'name' => 'MacBook Air M3 2024',
            'price' => 27990000,
            'description' => 'Laptop mỏng nhẹ, chip M3 hiệu năng cao, pin trâu.',
            'status' => 'published',
        ]);

        Product::create([
            'category_id' => $cat3->id,
            'name' => 'Máy in HP LaserJet Pro',
            'price' => 3500000,
            'description' => 'Máy in laser đen trắng, tốc độ in nhanh, phù hợp văn phòng.',
            'status' => 'draft',
        ]);

        // 4. Dùng vòng lặp tạo thêm 7 sản phẩm nữa cho đủ 10 theo yêu cầu
        for ($i = 4; $i <= 10; $i++) {
            Product::create([
                'category_id' => $cat1->id, // Mặc định gán vào danh mục 1
                'name' => 'Sản phẩm mẫu số ' . $i,
                'price' => rand(1000000, 20000000), // Giá ngẫu nhiên
                'description' => 'Đây là mô tả tự động cho sản phẩm mẫu số ' . $i,
                'status' => $i % 2 == 0 ? 'published' : 'draft', // Chuyển đổi trạng thái ngẫu nhiên
            ]);
        }
    }
}