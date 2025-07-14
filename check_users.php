<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Available users (potential clients):\n";
$users = App\Models\User::select('id', 'name', 'email', 'role_id')->get();
foreach($users as $user) {
    echo "ID: {$user->id}, Name: {$user->name}, Email: {$user->email}, Role: {$user->role_id}\n";
}

echo "\nAvailable drivers:\n";
$drivers = App\Models\User::where('role_id', 3)->select('id', 'name', 'email')->get();
foreach($drivers as $driver) {
    echo "ID: {$driver->id}, Name: {$driver->name}, Email: {$driver->email}\n";
}
