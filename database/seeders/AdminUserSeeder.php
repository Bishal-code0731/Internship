<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed the application's database with initial admin user
     * and sample users for each role.
     */
    public function run()
    {
        // Create primary admin user
        User::create([
            'name' => 'System Admin',
            'email' => 'admin@epharma.com',
            'password' => Hash::make('Bishal12#'), // Always use strong passwords
            'role' => 'admin',
            'email_verified_at' => now(), // Mark as verified
        ]);
        
        // Create 5 pharmacist users
        User::factory()->count(5)->create([
            'role' => 'pharmacist',
            'password' => Hash::make('PharmacistPass123!') // Common password for testing
        ]);
        
        // Create 20 customer users with random data
        User::factory()->count(20)->create([
            'role' => 'customer',
            'password' => Hash::make('CustomerPass123!')
        ]);
        
        // Output progress
        $this->command->info('Successfully seeded:');
        $this->command->info('- 1 admin user (admin@epharma.com)');
        $this->command->info('- 5 pharmacist users');
        $this->command->info('- 20 customer users');
    }
}