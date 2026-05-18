<?php

namespace App\Services;

use Ecpay\Sdk\Factories\Factory;
use Ecpay\Sdk\Services\CheckMacValueService;

class EcpayLogisticsService
{
    protected string $merchantId;
    protected Factory $factory;

    public function __construct()
    {
        $this->merchantId = config('services.ecpay.logistics.merchant_id');

        $this->factory = new Factory([
            'hashKey' => config('services.ecpay.logistics.hash_key'),
            'hashIv'  => config('services.ecpay.logistics.hash_iv'),
            'hashMethod' => CheckMacValueService::METHOD_MD5,  // 物流用 MD5
        ]);
    }

    /**
     * 產生選店地圖表單
     */
    public function generateStoreMapForm(string $logisticsSubType, string $token): string
    {
        $input = [
            'MerchantID'       => $this->merchantId,
            'LogisticsType'    => 'CVS',
            'LogisticsSubType' => $logisticsSubType, // 萊爾富/全家...等
            'IsCollection'     => 'N',
            'ServerReplyURL'   => config('services.ecpay.tunnel_url') . '/api/logistics/store-reply',
            'ExtraData'        => $token // 把 token 帶給綠界，選完後會原封不動回傳
        ];

        $action = 'https://logistics-stage.ecpay.com.tw/Express/map';

        $formService = $this->factory->create('AutoSubmitFormWithCmvService');

        return $formService->generate($input, $action);
    }

    /**
     * 建立超商取貨物流訂單
     */
    public function createShippingOrder($order): array
    {
        $default_shipping_address = $order->buyer->shipping_address()->where('is_default', true)->first();
        $input = [
            'MerchantID'        => $this->merchantId,
            'MerchantTradeNo'   => $order->order_no,
            'MerchantTradeDate' => date('Y/m/d H:i:s'),
            'LogisticsType'     => 'CVS',
            'LogisticsSubType'  => $default_shipping_address->logistics_sub_type,
            'GoodsAmount'       => (int) $order->total_price,
            'GoodsName'         => '羊毛商城商品', // 不能有特殊符號 反正買家也不會看到就不用商品名稱了
            'SenderName'        => $order->shop->owner->name,
            'SenderPhone'       => $order->shop->owner->phone,
            'ReceiverName'      => $default_shipping_address->receiver_name,
            'ReceiverCellPhone'     => $default_shipping_address->receiver_phone,
            'ReceiverStoreID'   => $default_shipping_address->store_id,
            'IsCollection'      => 'N',
            'ServerReplyURL'    => config('services.ecpay.tunnel_url') . '/api/logistics/callback',
        ];

        $action = 'https://logistics-stage.ecpay.com.tw/Express/Create';

        $postService = $this->factory->create('PostWithCmvStrResponseService');
        $response = $postService->post($input, $action);
        $body = $response['body'];

        if (str_starts_with($body, '1|')) {
            parse_str(substr($body, 2), $result);
            \Log::info('parsed result: ' . json_encode($result));
            return $result;
        }
        
        return ['RtnCode' => '0', 'RtnMsg' => explode('|', $body)[1] ?? '未知錯誤'];
    }
}