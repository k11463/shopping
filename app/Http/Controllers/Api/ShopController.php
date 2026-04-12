<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

use function PHPUnit\Framework\isNull;

class ShopController extends Controller
{
    public function UpdateShopProfile(Request $req)
    {
        // 轉回陣列
        if (is_string($req->businessHours)) {
            $req->merge([
                'businessHours' => json_decode($req->businessHours, true)
            ]);
        }

        $rules = [
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'name' => 'max:10',
            // 驗證 businessHours 必須是陣列
            'businessHours' => 'required|array',
            
            // 驗證底下的週一到週日 key 必須存在
            'businessHours.monday' => 'required|array',
            'businessHours.tuesday' => 'required|array',
            'businessHours.wednesday' => 'required|array',
            'businessHours.thursday' => 'required|array',
            'businessHours.friday' => 'required|array',
            'businessHours.saturday' => 'required|array',
            'businessHours.sunday' => 'required|array',
            
            // 驗證時間格式必須為 00:00 (HH:mm)
            'businessHours.*.open' => 'required|date_format:H:i',
            'businessHours.*.close' => 'required|date_format:H:i',
        ];

        $attributes = [
            'name' => '商場名稱',
            'avatar' => '商場圖片',
            'businessHours.*.open' => '開始時間',
            'businessHours.*.close' => '結束時間'
        ];

        $req->validate($rules, [], $attributes);

        $shop = Auth::user()->shop;

        $data = collect($req->only(['name', 'address', 'businessHours']))
        ->filter(fn($value) => !is_null($value) && $value !== '')
        ->toArray();

        if ($req->hasFile('avatar')){
            if ($shop->avatar && Storage::disk('public')->exists($shop->avatar)){
                Storage::disk('public')->delete($shop->avatar);
            }

            $data['avatar'] = $req->file('avatar')->store('avatars', 'public');
        }

        if (!empty($data))
            $shop->update($data);

        return response()->json($shop);
    }

    public function GetShopProfile()
    {
        $shop = Auth::user()->shop;
        return response()->json($shop);
    }
}
