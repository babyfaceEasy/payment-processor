<?php
namespace App\Exceptions;

use Exception;

class PaymentProcessingException extends Exception
{
    protected array $payload;

    public function __construct(string $message = "Payment processing failed", int $code = 0, array $payload = [])
    {
        parent::__construct($message, $code);
        $this->payload = $payload;
    }

    public function getPayload(): array
    {
        return $this->payload;
    }
}
