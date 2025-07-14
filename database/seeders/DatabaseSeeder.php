<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed roles first
        $this->call(RoleSeeder::class);

        // Create admin user if it doesn't exist
        $adminRole = Role::where('name', 'admin')->first();
        $driverRole = Role::where('name', 'driver')->first();

        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role_id' => $adminRole->id,
            ]
        );

        User::firstOrCreate(
            ['email' => 'driver@example.com'],
            [
                'name' => 'Test Driver',
                'password' => Hash::make('password'),
                'role_id' => $driverRole->id,
            ]
        );

        // Seed clients
        $this->call(ClientSeeder::class);

        // Create some test voyages if needed
        if (app()->environment('local') && \App\Models\Voyage::count() === 0) {
            \App\Models\Voyage::factory(10)->create([
                'fournisseur_id' => User::where('email', 'admin@example.com')->first()->id,
                'sous_traitant_id' => User::where('email', 'driver@example.com')->first()->id,
            ]);
        }
    }
}
