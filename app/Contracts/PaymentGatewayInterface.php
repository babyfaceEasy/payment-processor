<?php
namespace App\Contracts;

interface PaymentGatewayInterface
{
    /**
     * Create a payment (charge).
     * @param array $data
     * @return array normalized response
     */
    public function createPayment(array $data): array;

    /**
     * Get payment status by transaction id
     */
    public function getPaymentStatus(string $transactionId): array;

    /**
     * Verify webhook signature/payload
     */
    public function verifyWebhook(array $payload, ?string $signature = null): bool;
}
