<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Models\VerificationCode;
use App\Http\Controllers\Controller;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function Register(Request $req)
    {
        // 驗證格式是否正確，不正確會回傳錯誤(例如:密碼不可為空 之類的)
        $req->validate([
            'email' => 'required|email|unique:users',
            'code' => 'required|digits:6',
            'password' => [
                'required',
                'confirmed',
                Password::min(8) //密碼規則
                ->letters() // 一定要有英文
                ->mixedCase() // 需包含大小寫英文
                ->symbols() // 需有符號
                ->numbers() // 需有數字
            ]
        ]);

        // 檢查驗證碼是否存在且有效
        $check = VerificationCode::where('type', 'email')
            ->where('key', $req->email)
            ->where('code', $req->code)
            ->where('expires_at', '>', now())
            ->first();

        if (!$check) {
            return response()->json(['errors' => ['code' => ['驗證碼錯誤或已過期']]], 422);
        }

        $user = User::create([
            'email' => $req->email,
            'password' => Hash::make($req->password),
        ]);

        // 建立使用者權限 (預設買家)
        $user->roles()->attach(1);

        $token = $user->createToken('auth_token')->plainTextToken;

        // 驗證完馬上刪掉，排除資安隱患 (如果不刪掉10分內還沒到期只要對方手上有email+code就可以重複修改密碼+敏感訊息)
        $check->delete();

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user->refresh()
        ], 201);
    }

    public function Login(Request $req)
    {
        $req->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // 拿user資料的同時撈取關聯role的資料
        $user = User::with('roles')->where('email', $req->email)->first();

        // 如果找不到使用者(上面$user = null的狀況)以及密碼錯誤則丟錯誤回去
        if (!$user || !Hash::check($req->password, $user->password))
        {
            throw ValidationException::withMessages([
                'email' => ['帳號或密碼錯誤']
            ]);
        }

        // 刪除舊token (雖然我沒做多裝置登入的功能但可以確保同一時間只有一個裝置登入)
        $user->tokens()->delete();

        // 生成新的token
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            "token_type" => 'Bearer',
            'user' => $user
        ]);
    }

    public function Logout(Request $req)
    {
        // 刪除當前使用的token
        $req->user()->currentAccessToken()->delete();

        return response()->json(['message' => "已成功登出"]);
    }
}
