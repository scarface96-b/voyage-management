<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Available vehicles:\n";
$vehicles = App\Models\Vehicle::select('id', 'name', 'license_plate', 'status')->get();
foreach($vehicles as $vehicle) {
    echo "ID: {$vehicle->id}, Name: {$vehicle->name}, Plate: {$vehicle->license_plate}, Status: {$vehicle->status}\n";
}
