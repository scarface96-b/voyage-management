<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleCleanupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * This seeder removes duplicate roles by keeping only one record per role name.
     */
    public function run()
    {
        // Get all roles grouped by name
        $rolesGrouped = DB::table('roles')
            ->select('id', 'name')
            ->get()
            ->groupBy('name');

        foreach ($rolesGrouped as $name => $roles) {
            // Keep the first role id, delete others
            $keepId = $roles->first()->id;
            $deleteIds = $roles->pluck('id')->filter(function ($id) use ($keepId) {
                return $id !== $keepId;
            });

            if ($deleteIds->isNotEmpty()) {
                DB::table('roles')->whereIn('id', $deleteIds)->delete();
                $this->command->info("Deleted duplicate roles for '{$name}': " . $deleteIds->implode(', '));
            }
        }
    }
}
