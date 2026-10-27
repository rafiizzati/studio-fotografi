<?php

namespace App\Modules\Payment;

use App\Modules\ModuleServiceProvider;

final class PaymentServiceProvider extends ModuleServiceProvider
{
    protected function moduleAlias(): string
    {
        return 'payment';
    }
}