<?php
namespace App\Services\Payment;

use App\Contracts\PaymentGatewayInterface;
use Illuminate\Contracts\Container\BindingResolutionException;

class PaymentManager
{
    protected PaymentGatewayInterface $gateway;

    public function __construct()
    {
        $default = config('payment.default', 'transvoucher');

        switch ($default) {
            case 'transvoucher':
                $this->gateway = app(TransvoucherService::class);
                break;
            case 'flashpay':
                $this->gateway = app(FlashPayService::class);
                break;
            default:
                $this->gateway = app(TransvoucherService::class);
                break;
        }
    }

    public function gateway(): PaymentGatewayInterface
    {
        return $this->gateway;
    }
}
