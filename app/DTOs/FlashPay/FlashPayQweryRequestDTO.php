<?php

namespace App\DTO\FlashPay;

class FlashPayQueryRequestDTO
{
    public string $merchantAccount;
    public string $orderNo;

    public function __construct(array $data)
    {
        $this->merchantAccount = $data['merchant_account'];
        $this->orderNo = $data['order_no'];
    }

    public function toArray(): array
    {
        return [
            'merchantAccount' => $this->merchantAccount,
            'orderNo' => $this->orderNo,
        ];
    }
}
