<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProductStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'       => 'required|string|max:255',
            'category_id' => 'required|integer|exists:categories,id',
            'description' => 'required|string', // 接收富文本 HTML
            'price'       => 'required|numeric|min:0',
            'images'      => 'required_without:existing_images|array|min:1', // 確保至少一張圖、如果沒有新圖片至少要有舊圖片(existing_images)
            'images.*'    => 'image|mimes:jpeg,png,jpg|max:2048', // 每張圖限制 2MB
            'existing_images' => 'required_without:images|array|min:1'
        ];
    }
    
    public function attributes(): array
    {
        return [
            'images' => '圖片',
            'images.*' => '圖片',
            'existing_images' => '圖片'
        ];
    }
}
