<?php
namespace App\DTOs\Payment;

use InvalidArgumentException;

final class CustomerDto
{
    public string $name;
    public string $email;
    public string $phone;

    public function __construct(string $name, string $email, string $phone)
    {
        $this->name = $name;
        $this->email = $email;
        $this->phone = $phone;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'] ?? '',
            email: $data['email'] ?? '',
            phone: $data['phone'] ?? ''
        );
    }

    public function validate(): void
    {
        if (empty($this->name) || empty($this->email) || empty($this->phone)) {
            throw new InvalidArgumentException('Customer name, email, and phone are required');
        }
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
        ];
    }
}
