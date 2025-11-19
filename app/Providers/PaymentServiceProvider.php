<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Contracts\PaymentGatewayInterface;
use App\Services\Payment\TransvoucherService;

class PaymentServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(TransvoucherService::class, function ($app) {
            return new TransvoucherService();
        });

        $this->app->bind(PaymentGatewayInterface::class, TransvoucherService::class);
    }

    public function boot()
    {
        //
    }
}
