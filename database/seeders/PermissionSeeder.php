<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create permissions
        $viewListingSearch = Permission::create(['name' => 'view listing search']);
        $rateListings = Permission::create(['name' => 'rate listings']);
        $favoriteListings = Permission::create(['name' => 'favorite listings']);
        $manageClinicListings = Permission::create(['name' => 'manage clinic listings']);
        $viewListingMetrics = Permission::create(['name' => 'view listing metrics']);

        // Create admin role and assign all permissions
        $adminRole = Role::create(['name' => 'admin']);
        $adminRole->givePermissionTo([
            $viewListingSearch,
            $rateListings,
            $favoriteListings,
            $manageClinicListings,
            $viewListingMetrics,
        ]);

        // Create user role and assign basic permissions
        $userRole = Role::create(['name' => 'user']);
        $userRole->givePermissionTo([
            $viewListingSearch,
            $rateListings,
            $favoriteListings,
        ]);

        // Assign admin role to the test user
        $user = \App\Models\User::where('email', 'test@example.com')->first();
        if ($user) {
            $user->assignRole('admin');
        }
    }
} 