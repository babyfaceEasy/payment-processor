<?php
namespace App\DTOs\Payment;

use InvalidArgumentException;

final class PaymentRequestDto
{
    public float $amount;
    public string $currency;
    public string $title;
    public CustomerDto $customer;
    public array $metadata = [];

    public function __construct(float $amount, string $currency, string $title, CustomerDto $customer, array $metadata = [])
    {
        $this->amount = $amount;
        $this->currency = $currency;
        $this->title = $title;
        $this->customer = $customer;
        $this->metadata = $metadata;
    }

    public static function fromArray(array $data): self
    {
        $customer = CustomerDto::fromArray($data['customer'] ?? []);
        return new self(
            amount: $data['amount'] ?? 0,
            currency: $data['currency'] ?? 'USD',
            title: $data['title'] ?? 'Payment',
            customer: $customer,
            metadata: $data['metadata'] ?? []
        );
    }

    public function validate(): void
    {
        if ($this->amount <= 0) {
            throw new InvalidArgumentException('Amount must be greater than 0');
        }

        if (empty($this->currency)) {
            throw new InvalidArgumentException('Currency is required');
        }

        $this->customer->validate();
    }

    public function toArray(): array
    {
        return [
            'amount' => $this->amount,
            'currency' => $this->currency,
            'title' => $this->title,
            'customer_details' => $this->customer->toArray(),
            'metadata' => $this->metadata,
        ];
    }
}
