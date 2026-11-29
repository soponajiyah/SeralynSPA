<?php
require_once 'D:/JIYH/UKK/seralyn-laravel/vendor/autoload.php';
$app = require 'D:/JIYH/UKK/seralyn-laravel/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ViewErrorBag;
DB::statement('SET FOREIGN_KEY_CHECKS=0');
$user = User::firstOrCreate(
    ['email' => 'test@example.com'],
    [
        'nama' => 'Test Pelanggan',
        'email' => 'test@example.com',
        'password' => bcrypt('password123'),
        'no_telepon' => '081234567890',
        'alamat' => 'Jl. Contoh No. 1',
        'foto_profil' => null,
        'role' => 'customer',
    ]
);
Auth::login($user);
$view = $app->make(Illuminate\View\Factory::class);
$treatments = \App\Models\Treatment::whereIn('status', ['active','available','aktif'])->orderBy('treatment_id')->get();
$rendered = $view->file(
    'D:/JIYH/UKK/seralyn-laravel/resources/views/reservation.blade.php',
    array_merge(compact('treatments'), ['errors' => new ViewErrorBag(new Illuminate\Support\MessageBag, 'default')]),
    []
);
echo $rendered->render();
