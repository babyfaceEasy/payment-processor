<?php
namespace App\DTOs\Payment;

final class PaymentMethodDto
{
    public string $card_number;
    public string $exp_month;
    public string $exp_year;
    public string $cvv;

    public function __construct(string $card_number, string $exp_month, string $exp_year, string $cvv)
    {
        $this->card_number = $card_number;
        $this->exp_month = $exp_month;
        $this->exp_year = $exp_year;
        $this->cvv = $cvv;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['card_number'] ?? $data['number'] ?? '',
            (string)($data['exp_month'] ?? $data['exp']['month'] ?? ''),
            (string)($data['exp_year'] ?? $data['exp']['year'] ?? ''),
            (string)($data['cvv'] ?? $data['cvc'] ?? '')
        );
    }
}
