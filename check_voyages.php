<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== Recent Voyages in Database ===\n";

$voyages = App\Models\Voyage::latest()->take(10)->get(['id', 'id_facture', 'created_at', 'fournisseur_id', 'status']);

if ($voyages->count() > 0) {
    foreach($voyages as $voyage) {
        echo "ID: {$voyage->id}\n";
        echo "Facture: {$voyage->id_facture}\n";
        echo "Created: {$voyage->created_at}\n";
        echo "Fournisseur: {$voyage->fournisseur_id}\n";
        echo "Status: {$voyage->status}\n";
        echo "---\n";
    }
} else {
    echo "No voyages found in database.\n";
}

echo "\nTotal voyages count: " . App\Models\Voyage::count() . "\n";
