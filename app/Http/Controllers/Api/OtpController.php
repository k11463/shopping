<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Mail\SendVerificationCode;
use App\Models\VerificationCode;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class OtpController extends Controller
{
    public function SendCode(Request $req)
    {
        $type = $req->type;
        $key = $req->key;

        $lastCode = VerificationCode::where('type', $type)->where('key', $key)->first();

        // diffInSeconds為計算兩個時間間格多少秒 created_at和now() < 60秒內就不給發送第二次
        if ($lastCode && $lastCode->created_at->diffInSeconds(now()) < 60) {
            return response()->json([
                'errors' => ['code' => ['發送過於頻繁，請於 ' . (60 - $lastCode->created_at->diffInSeconds(now())) . ' 秒後再試']]
            ], 422);
        }

        if ($type === 'phone' && $this->IsPhoneNumberNine($key))
            $key = '0'.$key;

        $niceNames = [
            'key' => ($type === 'email' ? '電子信箱' : '手機號碼')
        ];

        $rules = [
            'email' => 'required|email|unique:users,email',
            'phone' => [
                'required',
                'regex:/^(09|9)\d{8}$/',
                'unique:users,phone'
            ]
        ];

        $req->validate(
            ['key' => $rules[$type]], 
            [],
            $niceNames
        );

        // 我需要從000000開始的驗證碼 如果直接用rand只能從100000開始 不然會出現rand到123驗證碼只有三位數這個問題
        $code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

        // 存到資料庫 設定10分鐘過期
        VerificationCode::updateOrCreate(
            [
                'type' => $type,
                'key' => $key
            ],
            [
                'code' => $code,
                'expires_at' => now()->addMinutes(10)
            ]
        );

        if ($type === 'email'){
            Mail::to($key)->send(new SendVerificationCode($code));
        }
        else if ($type === 'phone'){
            // 沒錢購買付費簡訊，所以存在本地測試
            $data = "[" . now()->format('Y/m/d H:i') . "]\n驗證裝置:{$type}\n裝置號碼:{$key}\n驗證碼:{$code}\n";
            Storage::append('otp.txt', $data);
        }
        else {
            //回傳給前端表示沒有這種東西
            return response()->json(['message' => '請檢查type是否錯誤'], 422);
        }

        return response()->json(['message' => '驗證碼以發送']);
    }

    function IsPhoneNumberNine(string $key)
    {
        return strlen($key) === 9 && !str_starts_with($key, '0');
    }
}
