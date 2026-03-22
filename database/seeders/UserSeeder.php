<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Rahim Uddin',
            'email'    => 'user@smartfood.com',
            'phone'    => '01712345678',
            'address'  => 'House 12, Road 5, Dhanmondi, Dhaka',
            'password' => Hash::make('user1234'),
        ]);

        $users = [
            ['Karim Hossain', 'karim@gmail.com',   '01898765432'],
            ['Sumaiya Akter', 'sumaiya@gmail.com',  '01612345678'],
            ['Farhan Ahmed',  'farhan@gmail.com',   '01511223344'],
            ['Nadia Islam',   'nadia@gmail.com',    '01911223344'],
        ];

        foreach ($users as [$name, $email, $phone]) {
            User::create([
                'name'     => $name,
                'email'    => $email,
                'phone'    => $phone,
                'address'  => 'Dhaka, Bangladesh',
                'password' => Hash::make('password123'),
            ]);
        }
    }
}
