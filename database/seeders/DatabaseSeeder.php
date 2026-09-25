<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
            // Run permission and role seeder first
            $this->call(PermissionSeeder::class);
            
            // Run user seeder to create admin/affiliate/customer users
            $this->call(UserSeeder::class);
