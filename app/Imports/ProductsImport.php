<?php
namespace App\Imports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        if (!isset($row['name'])) {
            return null;
        }

        // Xử lý chuyển đổi trạng thái thành chuỗi đúng chuẩn ENUM của database
        // Thường ENUM mẫu sẽ dùng 'draft' và 'published' (hoặc 'publish')
        $statusValue = 'draft'; 
        if (isset($row['status'])) {
            $statusText = trim(mb_strtolower($row['status']));
            if (str_contains($statusText, 'xuất bản') || str_contains($statusText, 'publish')) {
                // Thử đổi thành 'published' hoặc 'publish' tùy theo cấu hình ENUM gốc của đề bài
                $statusValue = 'published'; 
            }
        }

        return new Product([
            'name'        => $row['name'],
            'category_id' => $row['category_id'],
            'price'       => $row['price'],
            'description' => $row['description'] ?? '',
            'status'      => $statusValue,
        ]);
    }
}