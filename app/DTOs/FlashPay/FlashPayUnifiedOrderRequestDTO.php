<?php

namespace App\DTO\FlashPay;

class FlashPayUnifiedOrderRequestDTO
{
    public string $merchantAccount;
    public string $orderNo;
    public string $notifyUrl;
    public string $returnUrl;
    public string $tradeAmount;
    public string $currency;
    public string $productName;
    public string $channelCode; // e.g. NAPS_LINK, GA_CARD...
    public array $channelExtra = [];

    public function __construct(array $data)
    {
        $this->merchantAccount = $data['merchant_account'];
        $this->orderNo = $data['order_no'];
        $this->notifyUrl = $data['notify_url'];
        $this->returnUrl = $data['return_url'] ?? '';
        $this->tradeAmount = $data['trade_amount'];
        $this->currency = $data['currency'];
        $this->productName = $data['product_name'];
        $this->channelCode = $data['channel_code'];
        $this->channelExtra = $data['channel_extra'] ?? [];
    }

    public function toArray(): array
    {
        return [
            "merchantAccount" => $this->merchantAccount,
            "orderNo" => $this->orderNo,
            "notifyUrl" => $this->notifyUrl,
            "returnUrl" => $this->returnUrl,
            "tradeAmount" => $this->tradeAmount,
            "currency" => $this->currency,
            "productName" => $this->productName,
            "channelCode" => $this->channelCode,
            "channelExtra" => $this->channelExtra,
        ];
    }
}
