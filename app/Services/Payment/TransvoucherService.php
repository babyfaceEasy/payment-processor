<?php
namespace App\Services\Payment;

use App\Contracts\PaymentGatewayInterface;
use App\Exceptions\PaymentProcessingException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TransvoucherService implements PaymentGatewayInterface
{
    protected string $base;
    protected string $apiKey;
    protected string $apiSecret;

    public function __construct()
    {
        $cfg = config('payment.gateways.transvoucher', []);
        $this->apiKey = $cfg['api_key'] ?? env('TRANSVOUCHER_API_KEY', '');
        $this->apiSecret = $cfg['api_secret'] ?? env('TRANSVOUCHER_API_SECRET', '');
        $env = $cfg['env'] ?? 'sandbox';
        $this->base = $env === 'production'
            ? ($cfg['production_base'] ?? 'https://api.transvoucher.com/v1.0')
            : ($cfg['sandbox_base'] ?? 'https://sandbox-api.transvoucher.com/v1.0');
    }

    protected function headers(): array
    {
        return [
            'Accept' => 'application/json',
            'X-API-Key' => $this->apiKey,
            'X-API-Secret' => $this->apiSecret,
        ];
    }

    public function createPayment(array $data): array
    {
        try {
            $response = Http::withHeaders($this->headers())
                ->post(rtrim($this->base, '/') . '/payment/create', $data);

            $body = $response->json() ?? [];

            if (!$body['success'] ?? false) {
                Log::error('Transvoucher createPayment failed', ['body' => $body]);
                throw new PaymentProcessingException('Payment creation failed', $response->status(), $body);
            }

            return ['status_code' => $response->status(), 'body' => $body['data']];
        } catch (\Exception $e) {
            throw new PaymentProcessingException($e->getMessage(), $e->getCode() ?: 500, []);
        }
    }

    public function getPaymentStatus(string $transactionId): array
    {
        try {
            $response = Http::withHeaders($this->headers())
                ->get(rtrim($this->base, '/') . "/payment/status/{$transactionId}");

            $body = $response->json() ?? [];

            if (!$body['success'] ?? false) {
                throw new PaymentProcessingException('Failed to fetch payment status', $response->status(), $body);
            }

            return ['status_code' => $response->status(), 'body' => $body['data']];
        } catch (\Exception $e) {
            throw new PaymentProcessingException($e->getMessage(), $e->getCode() ?: 500, []);
        }
    }

    public function verifyWebhook(array $payload, ?string $signature = null): bool
    {
        $secret = env('TRANSVOUCHER_WEBHOOK_SECRET');

        if (!$secret || !$signature) {
            return false;
        }

        $rawPayload = json_encode($payload, JSON_UNESCAPED_SLASHES); // raw payload
        $computed = hash_hmac('sha256', $rawPayload, $secret);

        return hash_equals($computed, $signature);
    }
}
