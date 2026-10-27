<?php

return [
    App\Providers\AppServiceProvider::class,
    App\Providers\FortifyServiceProvider::class,
    App\Modules\Admin\AdminServiceProvider::class,
    App\Modules\Photography\PhotographyServiceProvider::class,
    App\Modules\Equipment\EquipmentServiceProvider::class,
    App\Modules\Ordering\OrderingServiceProvider::class,
    App\Modules\Payment\PaymentServiceProvider::class,
    App\Modules\Reporting\ReportingServiceProvider::class,
];