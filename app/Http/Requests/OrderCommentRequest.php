<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class OrderCommentRequest extends FormRequest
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
            'order_id'   => 'required|exists:orders,id',
            'product_id' => 'required|array',
            'product_id.*' => 'required',
            'rating'     => 'required|array',
            'content'    => 'required|array',
            'rating.*'   => 'required|integer|min:1|max:5', // .*代表對陣列每個元素都進行檢查
            'content.*'  => 'required|string|min:2',
            'images'     => 'nullable|array',
        ];
    }

    public function messages(): array
    {
        return [
            'rating.*.required' => '請給予評分',
            'content.*.min'     => '評論最少要2個字',
        ];
    }

    public function attributes(): array
    {
        return [
            'order_id'  => '訂單編號',
            'product_id.*'=> '商品編號',
            'rating.*' => '評分',
            'content.*' => '評論內容'
        ];
    }
}
