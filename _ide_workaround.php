<?php
namespace App\Models;

/**
 * 這是一個「欺騙」IDE 的檔案，讓你不用在每個 Model 手動加註解
 * Intelephense 會讀取這個檔案，然後把這些方法賦予所有的 Model
 */
class Order extends \Illuminate\Database\Eloquent\Model {
    /**
     * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Order query()
     * @method static \App\Models\Order findOrFail($id, $columns = ['*'])
     */
    public static function f(){} // 這行只是為了觸發索引
}

class User extends \Illuminate\Database\Eloquent\Model {
    /**
     * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\User query()
     * @method static \App\Models\User findOrFail($id, $columns = ['*'])
     */
}