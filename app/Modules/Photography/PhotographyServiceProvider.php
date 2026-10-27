<?php

namespace App\Modules\Photography;

use App\Modules\ModuleServiceProvider;

final class PhotographyServiceProvider extends ModuleServiceProvider
{
    protected function moduleAlias(): string
    {
        return 'photography';
    }
}