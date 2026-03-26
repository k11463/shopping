<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VerificationCode;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

use function Symfony\Component\Clock\now;

class UserController extends Controller
{
    public function UpdateEmail(Request $req)
    {
        $req->validate(['email' => "required|email|unique:users"]);
        
        $check = VerificationCode::where('email', $req->email)->where('code', $req->code)->where('expires_at', '>', now())->first();

        if (!$check)
        {
            return response()->json(['errors' => ['code' => ["驗證碼錯誤或已過期"]]], 422);
        }

        // 獲取當前使用者，使用這方法拿user需要掛到 middleware auth:sanctum 下
        $user = Auth::user();

        $user->update([
            'email' => $req->email,
            'email_verified_at' => now()
        ]);

        // 刪除驗證碼避免重複使用
        $check->delete();

        return response()->json([
            'message' => "信箱更新成功",
            'user' => $user->load('roles')
        ]);
    }
}
