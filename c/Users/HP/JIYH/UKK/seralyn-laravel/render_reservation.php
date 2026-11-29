<?php
require_once '/c/Users/HP/JIYH/UKK/seralyn-laravel/vendor/autoload.php';
$app = require '/c/Users/HP/JIYH/UKK/seralyn-laravel/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$view = $app->make(Illuminate\View\Factory::class);
$treatments = \App\Models\Treatment::whereIn('status', ['active','available','aktif'])->orderBy('treatment_id')->get();
$rendered = $view->file(
    '/c/Users/HP/JIYH/UKK/seralyn-laravel/resources/views/reservation.blade.php',
    compact('treatments'),
    256
);
echo $rendered->render();
