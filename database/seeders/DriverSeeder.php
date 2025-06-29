<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Driver;
use Illuminate\Support\Facades\Hash;

class DriverSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       Driver::create([
            'name' => 'Ahmed Ali',
            'age' => 45,
            'address' => '123 Street, Cairo',
            'license' => 'A123456',
            'email' => 'ahmed.ali@example.com',
            'password' => Hash::make('password123'),
            'phone_number' => '01012345678'
        ]);

        Driver::create([
            'name' => 'Mohamed Hassan',
            'age' => 39,
            'address' => '456 Avenue, Giza',
            'license' => 'B654321',
            'email' => 'mohamed.hassan@example.com',
            'password' => Hash::make('password456'),
            'phone_number' => '01123456789'
        ]);

        Driver::create([
            'name' => 'Sara Youssef',
            'age' => 32,
            'address' => '789 Road, Alexandria',
            'license' => 'C789123',
            'email' => 'sara.youssef@example.com',
            'password' => Hash::make('password789'),
            'phone_number' => '01234567890'
        ]);  }
}
