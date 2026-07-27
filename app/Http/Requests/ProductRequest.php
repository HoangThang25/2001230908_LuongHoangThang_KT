<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize()
    {
        return true; 
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:200',
            'category_id' => 'required|exists:categories,id', // Đã sửa: required
            'price' => 'required|numeric|gt:0', // Đã sửa: gt:0 (lớn hơn 0)
            'description' => 'nullable|string',
            'image_up' => 'nullable|image|mimes:jpg,png,webp|max:20', // Đã sửa: đúng đuôi file đề yêu cầu
            'document_up' => 'nullable|file|mimes:pdf,doc,docx|max:50', 
            'status' => 'required|in:draft,published',
        ];
    }

    public function messages()
    {
        // Đã bổ sung việt hóa 100% tất cả các trường hợp
        return [
            'name.required' => 'Tên sản phẩm không được để trống.',
            'name.max' => 'Tên sản phẩm không được vượt quá 200 ký tự.',
            
            'category_id.required' => 'Vui lòng chọn danh mục sản phẩm.',
            'category_id.exists' => 'Danh mục đã chọn không hợp lệ.',
            
            'price.required' => 'Giá sản phẩm không được để trống.',
            'price.numeric' => 'Giá sản phẩm phải là số.',
            'price.gt' => 'Giá sản phẩm phải lớn hơn 0.',
            
            'image_up.image' => 'Tệp tải lên phải là hình ảnh.',
            'image_up.mimes' => 'Hình ảnh phải có định dạng jpg, png, hoặc webp.',
            'image_up.max' => 'Dung lượng ảnh không được vượt quá 20KB.',
            
            'document_up.mimes' => 'Tài liệu phải có định dạng pdf, doc, hoặc docx.',
            'document_up.max' => 'Dung lượng tài liệu không được vượt quá 50KB.',
            
            'status.required' => 'Vui lòng chọn trạng thái.',
            'status.in' => 'Trạng thái chọn không hợp lệ.'
        ];
    }
}