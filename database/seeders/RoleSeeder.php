<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = [
            [
                'name' => 'user',
                'display_name' => 'User Biasa',
            ],
            [
                'name' => 'admin',
                'display_name' => 'Administrator',
            ],
            [
                'name' => 'manager',
                'display_name' => 'Manager',
            ]
        ];
        DB::table('role')->insert($role);
    }
}
