<?php

namespace App\Services;

use Ecpay\Sdk\Services\CheckMacValueService;
use Ecpay\Sdk\Factories\Factory;

class EcpayPaymentService
{
    protected string $merchantId;
    protected Factory $factory; 
    protected CheckMacValueService $checkMacValueService;

    public function __construct()
    {
        $this->merchantId = config('services.ecpay.payment.merchant_id');
        
        $this->factory = new Factory([
            'hashKey' => config('services.ecpay.payment.hash_key'),
            'hashIv'  => config('services.ecpay.payment.hash_iv'),
        ]);

        $this->checkMacValueService = new CheckMacValueService(
            config('services.ecpay.hash_key'),
            config('services.ecpay.hash_iv'),
            1 // SHA256
        );
    }

    public function generateOrderData($order): string
    {
        $input = [
            'MerchantID'        => $this->merchantId,
            'MerchantTradeNo'   => $order->order_no,
            'MerchantTradeDate' => date('Y/m/d H:i:s'),
            'PaymentType'       => 'aio',
            'TotalAmount'       => (int) $order->total_price,
            'TradeDesc'         => $order->shop->name . '訂單',
            'ItemName'          => $this->formatItemNames($order->items),
            'ReturnURL'         => config('services.ecpay.tunnel_url') . '/api/payment/callback',
            'ChoosePayment'     => 'ALL',
            'EncryptType'       => 1,
            'OrderResultURL'    => config('services.ecpay.tunnel_url') . '/order-success',
        ];

        $action = 'https://payment-stage.ecpay.com.tw/Cashier/AioCheckOut/V5';

        // 透過 Factory 建立帶有 CheckMacValue 的自動提交表單服務
        $autoSubmitFormService = $this->factory->create('AutoSubmitFormWithCmvService');

        return $autoSubmitFormService->generate($input, $action);
    }

    public function formatItemNames($items): string
    {
        $names = $items->map(fn($item) => $item->product->title)->toArray();

        return mb_substr(implode('#', $names), 0, 200);
    }

    public function verifyCallback(array $data): bool
    {
        return $this->checkMacValueService->verify($data);
    }
}