<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = [
            [
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => bcrypt('adminpassword'),
                'role_id' => 1,
            ],
            [
                'name' => 'User',
                'email' => 'user@example',
                'password' => bcrypt('userpassword'),
                'role_id' => 2,
            ],
            [
                'name' => 'Manager',
                'email' => 'manage@exampe.com',
                'password' => bcrypt('managerpassword'),
                'role_id' => 3,
            ],
        ];
        DB::table('users')->insert($user);
    }
}
