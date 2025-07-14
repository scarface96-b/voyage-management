<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clients = [
            [
                'name' => 'Client A',
                'email' => 'clienta@example.com',
                'phone' => '1234567890',
                'address' => '123 Main St, City A',
                'notes' => 'Important client',
            ],
            [
                'name' => 'Client B',
                'email' => 'clientb@example.com',
                'phone' => '0987654321',
                'address' => '456 Elm St, City B',
                'notes' => 'New client',
            ],
            [
                'name' => 'Client C',
                'email' => 'clientc@example.com',
                'phone' => '5555555555',
                'address' => '789 Oak St, City C',
                'notes' => '',
            ],
        ];

        foreach ($clients as $client) {
            Client::firstOrCreate(['email' => $client['email']], $client);
        }
    }
}
