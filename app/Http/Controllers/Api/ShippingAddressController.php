<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ShippingAddressRequest;
use Illuminate\Http\Request;
use App\Models\UserShippingAddress;
use Auth;
use Illuminate\Support\Facades\DB;

class ShippingAddressController extends Controller
{
    public function GetShippingAddress()
    {
        $addresses = Auth::user()->shipping_address()->orderBy('is_default', 'desc')->get();
        return response()->json($addresses);
    }

    // 儲存新地址
    public function CreateShippingAddress(ShippingAddressRequest $request)
    {        
        try{
            return DB::transaction(function () use ($request) {
                $user = Auth::user();
                $is_default = $request->boolean('is_default');

                // 如果存了一個預設地址進來要先把其他預設地址刪除
                if ($is_default) {
                   $user->shipping_address()->update(['is_default' => false]);
                }

                $hasAnyAddress = $user->shipping_address()->exists();
                $attributes = $request->only(['receiver_name', 'receiver_phone', 'logistics_sub_type', 'store_id', 'store_name']);
                $address = $user->shipping_address()->updateOrCreate(
                    $attributes, // 比對條件
                    ['is_default' => $hasAnyAddress ? $is_default : true]
                );

                // wasRecentlyCreated可以判斷是新增資料還是更新資料
                // $returnMsg = $address->wasRecentlyCreated ? '地址建立成功' : '地址已存在，已更新其預設狀態';

                return response()->json($address, 200);
            });
        }catch(\Exception $e){
            return response()->json($e->getMessage(), 400);
        }
    }

    // 刪除地址
    public function RemoveShippingAddress($id)
    {
        UserShippingAddress::where('id', $id)
            ->where('user_id', Auth::user()->id)
            ->delete();

        return response()->json('地址已刪除');
    }

    // 設為預設
    public function setDefault($id)
    {
        Auth::user()->shipping_address()->update(['is_default' => false]);

        Auth::user()->shipping_address()->where('id', $id)->update(['is_default' => true]);

        return response()->json('已將地址設為預設');
    }
}
