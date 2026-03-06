<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name'          => 'Alice Author',
                'email'         => 'author@example.com',
                'password_hash' => Hash::make('password'),
                'role'          => UserRole::AUTHOR->value,
                'is_active'     => 1,
                'created_by'    => 1,
                'updated_by'    => 1,
            ],
            [
                'name'          => 'Mark Manager',
                'email'         => 'manager@example.com',
                'password_hash' => Hash::make('password'),
                'role'          => UserRole::MANAGER->value,
                'is_active'     => 1,
                'created_by'    => 1,
                'updated_by'    => 1,
            ],
            [
                'name'          => 'Adam Admin',
                'email'         => 'admin@example.com',
                'password_hash' => Hash::make('password'),
                'role'          => UserRole::ADMIN->value,
                'is_active'     => 1,
                'created_by'    => 1,
                'updated_by'    => 1,
            ],
        ];

        foreach ($users as $data) {
            User::create($data);
        }
    }
}
