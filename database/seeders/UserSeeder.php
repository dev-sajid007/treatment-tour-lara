<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Super Admin', 'email' => 'superadmin@gmail.com', 'password' => '12345678', 'role' => 'superadmin'],
            ['name' => 'Admin User', 'email' => 'admin@gmail.com', 'password' => '12345678', 'role' => 'admin'],
            ['name' => 'Sumon', 'email' => 'patient@gmail.com', 'password' => '12345678', 'role' => 'patient'],
            ['name' => 'Dr. Smith', 'email' => 'doctor@gmail.com', 'password' => '12345678', 'role' => 'doctor'],
            ['name' => 'Hospital Manager', 'email' => 'hospital@gmail.com', 'password' => '12345678', 'role' => 'hospital'],
            ['name' => 'Clinic Manager', 'email' => 'clinic@gmail.com', 'password' => '12345678', 'role' => 'clinic'],
            ['name' => 'Sumon', 'email' => 'beautician@gmail.com', 'password' => '12345678', 'role' => 'beautician'],
            ['name' => 'Astro Guru', 'email' => 'astrologist@gmail.com', 'password' => '12345678', 'role' => 'astrologist'],
            ['name' => 'Marketing Expert', 'email' => 'marketer@gmail.com', 'password' => '12345678', 'role' => 'marketer'],
            ['name' => 'IT Specialist', 'email' => 'it@gmail.com', 'password' => '12345678', 'role' => 'it'],
        ];

        foreach ($users as $userData) {
            $user = User::updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make($userData['password']),
                ]
            );

            $role = Role::firstOrCreate(['name' => $userData['role']]);
            $user->syncRoles([$role]);
        }
    }
}