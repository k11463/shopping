<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ShippingAddressRequest extends FormRequest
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
            'receiver_name'  => ['required', 'regex:/^[\x{4e00}-\x{9fa5}a-zA-Z\s]+$/u', 
            function ($attribute, $value, $fail) { // 雖然沒用到 $attribute，但位置要留著否則會報錯
                $cleanValue = trim($value);
                // mb_strwidth的中文算 2位元，英文算 1位元
                $width = mb_strwidth($cleanValue, 'UTF-8');

                // 綠界規定中文 2~10 字，英文 4~20 字
                if ($width < 4 || $width > 20) {
                    $fail('姓名長度不正確（中文需 2-10 字，英文需 4-20 字）。');
                }
            },],
            'receiver_phone' => ['required', 'regex:/^09\d{8}$/'],
            'store_id' => 'required',
            'store_name' => 'required',
            'logistics_sub_type' => 'required'
        ];
    }

    public function attributes(): array
    {
        return [
            'receiver_name' => '收件者姓名',
            'receiver_phone' => '收件者手機',
        ];
    }

    public function messages(): array
    {
        return [
            'receiver_name.regex' => '收件者姓名僅允許輸入中英文與空格',
            'receiver_phone.regex' => '收件者手機格式不正確，必須為 09 開頭的 10 位數字',
            'store_id.required' => '尚未選擇門市或門市資訊錯誤',
            'store_name.required' => '尚未選擇門市或門市資訊錯誤',
            'logistics_sub_type.required' => '尚未選擇物流類型',
        ];
    }
}
