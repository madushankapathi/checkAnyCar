<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // user1 → all access
        User::create([
            'username' => 'user1@gmail.com',
            'password' => Hash::make('user1'),
            'access_ids' => [1,2,3],
        ]);

        // user2 → projects only
        User::create([
            'username' => 'user2@gmail.com',
            'password' => Hash::make('user2'),
            'access_ids' => [2],
        ]);

        // user3 → home & users
        User::create([
            'username' => 'user3@gmail.com',
            'password' => Hash::make('user3'),
            'access_ids' => [1,3],
        ]);
    }
}
