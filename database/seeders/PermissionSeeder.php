<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'create-post'],
            ['name' => 'edit-post'],
            ['name' => 'delete-post'],
            ['name' => 'view-post'],
        ];

        \DB::table('permission')->insert($permissions);
    }
}
