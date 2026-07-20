<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dummyUsers = [
            ['name' => 'admin', 'email' => 'admin@gmail.com', 'password' => 'Admin@123', 'mobile' => '309-300-9739', 'status' => 'Active'],
           
        ];

        foreach ($dummyUsers as $data) {
            User::updateOrCreate(
                ['email' => $data['email']], 
                [
                    'name' => $data['name'],
                    'mobile' => $data['mobile'],
                    'password' => Hash::make('password'), 
                    'status' => $data['status'],
                ]
            );
        }
    }
}
