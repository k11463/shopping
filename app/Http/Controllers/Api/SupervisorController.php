<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Supervisor;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SupervisorController extends Controller
{
    public function Login(Request $req)
    {
        $rules = [
            'account' => 'required',
            'password' => 'required'
        ];

        $attributes = [
            'account' => '帳號',
            'password' => '密碼'
        ];

        $req->validate($rules, [], $attributes);

        $supervisor = Supervisor::where('account', $req->account)->first();
        if (!$supervisor || !Hash::check($req->password, $supervisor->password)){
            return response()->json(['message' => "帳號或密碼錯誤"], 422);
        }

        $supervisor->tokens()->delete();

        $token = $supervisor->createToken('supervisor_token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'token_type'=>'Bearer',
            'supervisor' => $supervisor
        ]);
    }

    public function GetSupervisor()
    {
        return response()->json(Auth::user());
    }
}
