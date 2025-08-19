<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('users')->insert([
            [
                'fullname' => 'Admin User',
                'email' => 'admin@admin.com',
                'password' => Hash::make('123456'),
                'status' => '1',

                'city' => 'Nairobi',
                'phone' => '0712345678',
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
