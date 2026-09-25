<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Create Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
                'status' => 'active',
            ]
        );
        
        // Assign admin role
        if (!$admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }

        // Create Affiliate User
        $affiliate = User::firstOrCreate(
            ['email' => 'affiliate@example.com'],
            [
                'name' => 'Affiliate User',
                'password' => bcrypt('password'),
                'status' => 'active',
                'referral_code' => 'AFF001',
            ]
        );
        
        // Assign affiliate role
        if (!$affiliate->hasRole('affiliate')) {
            $affiliate->assignRole('affiliate');
        }

        // Create Customer User
        $customer = User::firstOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name' => 'Customer User',
                'password' => bcrypt('password'),
                'status' => 'active',
            ]
        );
        
        // Assign customer role
        if (!$customer->hasRole('customer')) {
            $customer->assignRole('customer');
        }

        echo "✅ Users seeded successfully!\n";
        echo "👉 Admin: admin@example.com / password\n";
        echo "👉 Affiliate: affiliate@example.com / password\n";
        echo "👉 Customer: customer@example.com / password\n";
    }
}
