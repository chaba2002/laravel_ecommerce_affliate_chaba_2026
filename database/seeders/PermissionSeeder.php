<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        // Reset cached permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ======================
        // PERMISSIONS
        // ======================
        $permissions = [
            // Admin Permissions
            'access admin panel',
            'manage users',
            'manage products',
            'manage categories',
            'manage orders',
            'manage commissions',
            'manage withdrawals',
            'view reports',
            'manage settings',

            // Affiliate Permissions
            'access affiliate dashboard',
            'view own referrals',
            'view own commissions',
            'view own withdrawals',
            'view affiliate link',

            // Customer Permissions
            'access customer dashboard',
            'view own orders',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // ======================
        // ROLES
        // ======================
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $affiliateRole = Role::firstOrCreate(['name' => 'affiliate']);
        $customerRole = Role::firstOrCreate(['name' => 'customer']);

        // Assign Permissions to Roles
        $adminRole->givePermissionTo(Permission::all()); // Admin ana yote

        $affiliateRole->givePermissionTo([
            'access affiliate dashboard',
            'view own referrals',
            'view own commissions',
            'view own withdrawals',
            'view affiliate link',
        ]);

        $customerRole->givePermissionTo([
            'access customer dashboard',
            'view own orders',
        ]);

        echo "✅ Permissions and Roles seeded successfully!\n";
    }
}