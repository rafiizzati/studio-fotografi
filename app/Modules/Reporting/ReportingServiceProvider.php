<?php

namespace App\Modules\Reporting;

use App\Modules\ModuleServiceProvider;

final class ReportingServiceProvider extends ModuleServiceProvider
{
    protected function moduleAlias(): string
    {
        return 'reporting';
    }
}