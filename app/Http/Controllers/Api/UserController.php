<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VerificationCode;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use function Symfony\Component\Clock\now;

class UserController extends Controller
{
    public function GetUser(Request $req)
    {
        // 使用 load('roles') 會把roles關聯塞給user
        $user = $req->user()->load('roles');
        return $user;
    }

    public function UpdateEmailOrPhone(Request $req)
    {
        $type = $req->type;
        $key = $req->key;
        
        $rules = [
            'email' => 'required|email|unique:users,email',
            'phone' => [
                'required',
                'regex:/^(09|9)\d{8}$/',
                'unique:users,phone'
            ]
        ];

        $req->validate(['key' => $rules[$type]]);

        if ($type === 'phone' && $this->IsPhoneNumberNine($key))
            $key = '0'.$key;

        $check = VerificationCode::where('type', $type)->where('key', $key)->where('code', $req->code)->where('expires_at', '>', now())->first();

        if (!$check)
        {
            return response()->json(['errors' => ['code' => ["驗證碼錯誤或已過期"]]], 422);
        }

        // 獲取當前使用者，使用這方法拿user需要掛到 middleware auth:sanctum 下
        $user = Auth::user();

        $user->update([
            $type => $key,
        ]);

        // 刪除驗證碼避免重複使用
        $check->delete();

        return response()->json([
            'user' => $user->load('roles')
        ]);
    }

    function IsPhoneNumberNine(string $key)
    {
        return strlen($key) === 9 && !str_starts_with($key, '0');
    }

    public function UpdateProfile(Request $req)
    {
        $req->validate([
            'nick_name' => 'max:8',
            'name' => 'max:5'
        ], [
            'nick_name.max' => '會員名稱不可超過8個字',
            'name.max' => '真實名稱不可超過5個字'
        ]);

        $user = Auth::user();

        // 只會獲取前端有送過來的資料 例如:只更改name就只會收到name
        $data = $req->only(['name', 'nick_name', 'address']);

        // 過濾空值
        $data = array_filter($data, function ($value) {
            return !is_null($value) && $value != '';
        });

        if (!empty($data))
            $user->update($data);
        
        return response()->json([
            'user' => $user->load('roles')
        ]);
    }

    public function UpdateAvatar(Request $req)
    {
        $req->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $user = Auth::user();

        if ($req->hasFile('avatar')){
            // 刪除舊頭像避免浪費空間
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)){
                Storage::disk('public')->delete($user->avatar);
            }

            $path = $req->file('avatar')->store('avatars', 'public');
            
            $user->update(['avatar' => $path]);

            return response()->json([
                'user' => $user->load('roles')
            ]);
        }

        return response()->json(['error' => '圖片上船失敗'], 400);
    }
}
