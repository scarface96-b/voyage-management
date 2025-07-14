<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run()
    {
        // Create admin role if it doesn't exist
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        
        // You can add other roles here as needed
        Role::firstOrCreate(['name' => 'user']);
        Role::firstOrCreate(['name' => 'driver']);
        Role::firstOrCreate(['name' => 'fournisseur']);
        Role::firstOrCreate(['name' => 'sous_traitant']);
    }
}
