<?php

namespace App\Modules\Equipment;

use App\Modules\ModuleServiceProvider;

final class EquipmentServiceProvider extends ModuleServiceProvider
{
    protected function moduleAlias(): string
    {
        return 'equipment';
    }
}