<?php

namespace App\Services\Payment;

use App\Contracts\PaymentGatewayInterface;
use App\DTO\FlashPay\FlashPayUnifiedOrderRequestDTO;
use App\DTO\FlashPay\FlashPayQueryRequestDTO;
use App\Helpers\RSAHelper;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FlashPayService implements PaymentGatewayInterface
{
    protected string $base;
    protected string $merchantAccount;
    protected string $applicationID;

    public function __construct()
    {
        $cfg = config('payment.gateways.flashpay');
        $this->base = $cfg['base_url'];
        $this->merchantAccount = $cfg['merchant_account'];
        $this->applicationID = $cfg['application_id'];
    }

    protected function endpoint(string $uri): string
    {
        return rtrim($this->base, '/') . $uri;
    }

    public function createPayment(array $payload): array
    {
        $dto = new FlashPayUnifiedOrderRequestDTO($payload);

        $data = $dto->toArray();
        $data["sign"] = RSAHelper::sign($data);

        Log::info("FlashPay UnifiedOrder Payload", $data);

        $response = Http::asJson()->post(
            $this->endpoint('/gateway/pay/unifiedOrder'),
            $data
        );

        $body = $response->json();

        Log::info("FlashPay UnifiedOrder Response", $body);

        return [
            'status_code' => $response->status(),
            'body' => $body,
        ];
    }

    public function getPaymentStatus(string $orderNo): array
    {
        $dto = new FlashPayQueryRequestDTO([
            'merchant_account' => $this->merchantAccount,
            'order_no' => $orderNo,
        ]);

        $data = $dto->toArray();
        $data["sign"] = RSAHelper::sign($data);

        Log::info("FlashPay Query Payload", $data);

        $response = Http::asJson()->post(
            $this->endpoint('/gateway/pay/query'),
            $data
        );

        return [
            'status_code' => $response->status(),
            'body' => $response->json(),
        ];
    }

    public function verifyWebhook(array $payload, ?string $signature = null): bool
    {
        return RSAHelper::verify($payload, $signature);
    }
}
