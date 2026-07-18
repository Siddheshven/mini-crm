<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@minicrm.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Create a sample employee
        User::create([
            'name'        => 'John Employee',
            'email'       => 'employee@minicrm.com',
            'password'    => Hash::make('password'),
            'role'        => 'employee',
            'employee_id' => 'EMP001',
            'mobile'      => '9876543210',
        ]);
    }
}
