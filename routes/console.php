<?php

use App\Services\OrderService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('orders:expire', function (OrderService $orders) {
    $this->info($orders->expireDue().' order(s) expired.');
})->purpose('Mark unpaid orders past their 60-minute deadline as expired');

Schedule::command('orders:expire')->everyFiveMinutes();

Artisan::command('shop:admin {email}', function (string $email) {
    $password = $this->secret('Password (min. 10 characters)');

    if (strlen((string) $password) < 10) {
        return $this->error('Password too short.');
    }

    $user = \App\Models\User::query()->firstOrNew(['email' => $email]);
    $user->forceFill(['name' => $user->name ?? 'Admin', 'password' => $password, 'is_admin' => true])->save();

    $this->info("Admin {$email} is ready. Log in at /admin.");
})->purpose('Create or update an admin login for the store');
