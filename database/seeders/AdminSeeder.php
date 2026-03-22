<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'name'     => 'Super Admin',
            'email'    => 'admin@smartfood.com',
            'password' => Hash::make('admin123'),
            'is_super' => true,
        ]);

        Admin::create([
            'name'     => 'Manager',
            'email'    => 'manager@smartfood.com',
            'password' => Hash::make('manager123'),
            'is_super' => false,
        ]);
    }
}
