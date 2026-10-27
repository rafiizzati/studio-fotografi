<?php

namespace App\Modules\Ordering;

use App\Modules\ModuleServiceProvider;

final class OrderingServiceProvider extends ModuleServiceProvider
{
    protected function moduleAlias(): string
    {
        return 'ordering';
    }
}